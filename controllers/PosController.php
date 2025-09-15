<?php

namespace app\controllers;

use Yii;
use app\models\Produk;
use app\models\KategoriProduk;
use app\models\PenjualanPos;
use app\models\ItemPenjualanPos;
use app\models\Anggota;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\AccessControl;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

class PosController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->identity->isAdmin() || Yii::$app->user->identity->isKasir();
                        }
                    ],
                ],
            ],
        ];
    }

    /**
     * POS Main Interface
     * @return string
     */
    public function actionIndex()
    {
        $this->view->title = 'Point of Sale';

        // Get all categories
        $categories = KategoriProduk::find()->where(['aktif' => true])->all();

        // Get products with pagination
        $query = Produk::find()
            ->where(['aktif' => true])
            ->andWhere(['>', 'stok_tersedia', 0]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 20,
            ],
            'sort' => [
                'defaultOrder' => [
                    'nama' => SORT_ASC,
                ]
            ],
        ]);

        return $this->render('index', [
            'categories' => $categories,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Search products by category or keyword
     */
    public function actionSearchProducts()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $kategoriId = Yii::$app->request->get('kategori_id');
        $keyword = Yii::$app->request->get('keyword');
        $page = (int) Yii::$app->request->get('page', 1);
        $limit = 20;
        $offset = ($page - 1) * $limit;

        $query = Produk::find()
            ->where(['aktif' => true])
            ->andWhere(['>', 'stok_tersedia', 0]);

        if ($kategoriId) {
            $query->andWhere(['kategori_id' => $kategoriId]);
        }

        if ($keyword) {
            $query->andWhere(['or',
                ['ilike', 'nama', $keyword],
                ['ilike', 'kode', $keyword],
                ['=', 'barcode', $keyword]
            ]);
        }

        $total = $query->count();
        $products = $query->offset($offset)->limit($limit)->all();

        $data = [];
        foreach ($products as $product) {
            $data[] = [
                'id' => $product->id,
                'nama' => $product->nama,
                'kode' => $product->kode,
                'harga_jual' => $product->harga_jual,
                'stok_tersedia' => $product->stok_tersedia,
                'satuan' => $product->satuan,
                'url_gambar' => $product->url_gambar ?: '/images/no-image.png',
                'kategori' => $product->kategori->nama ?? 'Tidak ada kategori',
                'formatted_harga' => Yii::$app->formatter->asCurrency($product->harga_jual, 'IDR'),
            ];
        }

        return [
            'success' => true,
            'data' => $data,
            'pagination' => [
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'hasNext' => ($offset + $limit) < $total,
            ]
        ];
    }

    /**
     * Get product by barcode
     */
    public function actionGetProductByBarcode()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $barcode = Yii::$app->request->get('barcode');

        if (!$barcode) {
            return ['success' => false, 'message' => 'Barcode diperlukan'];
        }

        $product = Produk::find()
            ->where(['barcode' => $barcode])
            ->andWhere(['aktif' => true])
            ->andWhere(['>', 'stok_tersedia', 0])
            ->one();

        if (!$product) {
            return ['success' => false, 'message' => 'Produk tidak ditemukan atau stok habis'];
        }

        return [
            'success' => true,
            'data' => [
                'id' => $product->id,
                'nama' => $product->nama,
                'kode' => $product->kode,
                'harga_jual' => $product->harga_jual,
                'stok_tersedia' => $product->stok_tersedia,
                'satuan' => $product->satuan,
                'formatted_harga' => Yii::$app->formatter->asCurrency($product->harga_jual, 'IDR'),
            ]
        ];
    }

    /**
     * Process sale transaction
     */
    public function actionProsesPenjualan()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Method tidak diizinkan'];
        }

        $data = Yii::$app->request->post();

        // Validate required fields
        if (empty($data['items']) || empty($data['metode_pembayaran']) || !isset($data['jumlah_bayar'])) {
            return ['success' => false, 'message' => 'Data transaksi tidak lengkap'];
        }

        $transaction = Yii::$app->db->beginTransaction();
        
        try {
            // Create sale record
            $penjualan = new PenjualanPos();
            $penjualan->nomor_penjualan = $this->generateNomorPenjualan();
            $penjualan->anggota_id = $data['anggota_id'] ?? null;
            $penjualan->kasir_id = Yii::$app->user->id;
            $penjualan->metode_pembayaran = $data['metode_pembayaran'];
            $penjualan->jumlah_bayar = (float) $data['jumlah_bayar'];
            $penjualan->catatan = $data['catatan'] ?? '';

            $subtotal = 0;
            $items = [];

            // Validate and calculate items
            foreach ($data['items'] as $item) {
                $produk = Produk::findOne($item['produk_id']);
                if (!$produk) {
                    throw new \Exception("Produk dengan ID {$item['produk_id']} tidak ditemukan");
                }

                if ($produk->stok_tersedia < $item['jumlah']) {
                    throw new \Exception("Stok {$produk->nama} tidak mencukupi");
                }

                $hargaSatuan = (float) $item['harga_satuan'];
                $jumlah = (int) $item['jumlah'];
                $diskon = (float) ($item['diskon'] ?? 0);
                $totalHarga = ($hargaSatuan * $jumlah) - $diskon;

                $subtotal += $totalHarga;

                $items[] = [
                    'produk' => $produk,
                    'jumlah' => $jumlah,
                    'harga_satuan' => $hargaSatuan,
                    'total_harga' => $totalHarga,
                    'diskon' => $diskon,
                ];
            }

            // Calculate totals
            $diskonGlobal = (float) ($data['diskon_global'] ?? 0);
            $penjualan->subtotal = $subtotal;
            $penjualan->jumlah_diskon = $diskonGlobal;

            $subtotalSetelahDiskon = $subtotal - $diskonGlobal;
            $pajak = $subtotalSetelahDiskon * (Yii::$app->params['pajak_persen'] / 100);
            
            $penjualan->jumlah_pajak = $pajak;
            $penjualan->total_penjualan = $subtotalSetelahDiskon + $pajak;
            $penjualan->jumlah_kembalian = $penjualan->jumlah_bayar - $penjualan->total_penjualan;

            if ($penjualan->jumlah_kembalian < 0) {
                throw new \Exception('Jumlah pembayaran kurang dari total belanja');
            }

            if (!$penjualan->save()) {
                throw new \Exception('Gagal menyimpan data penjualan: ' . implode(', ', $penjualan->getFirstErrors()));
            }

            // Save sale items and update stock
            foreach ($items as $item) {
                $itemPenjualan = new ItemPenjualanPos();
                $itemPenjualan->penjualan_id = $penjualan->id;
                $itemPenjualan->produk_id = $item['produk']->id;
                $itemPenjualan->jumlah = $item['jumlah'];
                $itemPenjualan->harga_satuan = $item['harga_satuan'];
                $itemPenjualan->total_harga = $item['total_harga'];
                $itemPenjualan->jumlah_diskon = $item['diskon'];

                if (!$itemPenjualan->save()) {
                    throw new \Exception('Gagal menyimpan item penjualan');
                }

                // Update product stock
                $item['produk']->stok_tersedia -= $item['jumlah'];
                if (!$item['produk']->save()) {
                    throw new \Exception('Gagal mengupdate stok produk');
                }
            }

            $transaction->commit();

            return [
                'success' => true,
                'message' => 'Transaksi berhasil disimpan',
                'data' => [
                    'nomor_penjualan' => $penjualan->nomor_penjualan,
                    'total_penjualan' => $penjualan->total_penjualan,
                    'jumlah_bayar' => $penjualan->jumlah_bayar,
                    'jumlah_kembalian' => $penjualan->jumlah_kembalian,
                ]
            ];

        } catch (\Exception $e) {
            $transaction->rollBack();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Search member by code or name
     */
    public function actionSearchAnggota()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $keyword = Yii::$app->request->get('keyword');

        if (!$keyword) {
            return ['success' => false, 'message' => 'Keyword diperlukan'];
        }

        $anggota = Anggota::find()
            ->where(['status_anggota' => 'aktif'])
            ->andWhere(['or',
                ['ilike', 'kode_anggota', $keyword],
                ['ilike', 'nama_lengkap', $keyword]
            ])
            ->limit(10)
            ->all();

        $data = [];
        foreach ($anggota as $member) {
            $data[] = [
                'id' => $member->id,
                'kode_anggota' => $member->kode_anggota,
                'nama_lengkap' => $member->nama_lengkap,
                'telepon' => $member->telepon,
            ];
        }

        return [
            'success' => true,
            'data' => $data
        ];
    }

    /**
     * Generate sales number
     */
    private function generateNomorPenjualan()
    {
        $prefix = 'POS' . date('Ymd');
        $sequence = Yii::$app->db->createCommand("SELECT nextval('seq_nomor_penjualan')")->queryScalar();
        return $prefix . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Print receipt
     */
    public function actionPrintReceipt($nomorPenjualan)
    {
        $penjualan = PenjualanPos::find()
            ->where(['nomor_penjualan' => $nomorPenjualan])
            ->with(['itemPenjualanPos.produk', 'kasir', 'anggota'])
            ->one();

        if (!$penjualan) {
            throw new NotFoundHttpException('Transaksi tidak ditemukan');
        }

        return $this->renderPartial('receipt', [
            'penjualan' => $penjualan,
        ]);
    }
}