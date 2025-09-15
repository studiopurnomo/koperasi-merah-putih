<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\data\ActiveDataProvider;
use app\models\Produk;
use app\models\KategoriProduk;

/**
 * Controller untuk manajemen produk
 */
class ProdukController extends Controller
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
                            return in_array(Yii::$app->user->identity->role, ['admin', 'kasir']);
                        }
                    ],
                ],
            ],
        ];
    }

    /**
     * Lists all products
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Produk::find()
                ->with(['kategori'])
                ->orderBy(['nama' => SORT_ASC]),
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * View product details
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Create new product
     */
    public function actionCreate()
    {
        $model = new Produk();
        $categories = KategoriProduk::find()->where(['status' => 'aktif'])->all();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Produk berhasil ditambahkan.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'categories' => $categories,
        ]);
    }

    /**
     * Update product
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $categories = KategoriProduk::find()->where(['status' => 'aktif'])->all();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Produk berhasil diperbarui.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
            'categories' => $categories,
        ]);
    }

    /**
     * Delete product
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Produk berhasil dihapus.');

        return $this->redirect(['index']);
    }

    /**
     * Search products for POS
     */
    public function actionSearch($q = '')
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $query = Produk::find()
            ->where(['status' => 'aktif'])
            ->andWhere(['>', 'stok', 0])
            ->andWhere(['or',
                ['like', 'nama', $q],
                ['like', 'kode', $q],
                ['like', 'barcode', $q]
            ])
            ->limit(20);
        
        $products = [];
        foreach ($query->all() as $produk) {
            $products[] = [
                'id' => $produk->id,
                'kode' => $produk->kode,
                'nama' => $produk->nama,
                'harga_jual' => $produk->harga_jual,
                'stok' => $produk->stok,
                'barcode' => $produk->barcode,
                'kategori' => $produk->kategori ? $produk->kategori->nama : '',
                'image' => $produk->gambar ? '/uploads/products/' . $produk->gambar : '/images/no-image.png',
            ];
        }
        
        return $products;
    }

    /**
     * Get product by barcode for POS
     */
    public function actionByBarcode($barcode)
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $produk = Produk::find()
            ->where(['barcode' => $barcode, 'status' => 'aktif'])
            ->andWhere(['>', 'stok', 0])
            ->one();
        
        if ($produk) {
            return [
                'success' => true,
                'product' => [
                    'id' => $produk->id,
                    'kode' => $produk->kode,
                    'nama' => $produk->nama,
                    'harga_jual' => $produk->harga_jual,
                    'stok' => $produk->stok,
                    'barcode' => $produk->barcode,
                    'kategori' => $produk->kategori ? $produk->kategori->nama : '',
                    'image' => $produk->gambar ? '/uploads/products/' . $produk->gambar : '/images/no-image.png',
                ]
            ];
        }
        
        return ['success' => false, 'message' => 'Produk tidak ditemukan atau stok habis'];
    }

    /**
     * Update stock
     */
    public function actionUpdateStok($id)
    {
        $model = $this->findModel($id);
        
        if (Yii::$app->request->isPost) {
            $stokBaru = (int) Yii::$app->request->post('stok');
            $keterangan = Yii::$app->request->post('keterangan');
            
            $stokLama = $model->stok;
            $model->stok = $stokBaru;
            
            if ($model->save()) {
                Yii::$app->session->setFlash('success', "Stok berhasil diperbarui dari {$stokLama} menjadi {$stokBaru}.");
            } else {
                Yii::$app->session->setFlash('error', 'Gagal memperbarui stok.');
            }
            
            return $this->redirect(['view', 'id' => $id]);
        }

        return $this->render('update-stok', [
            'model' => $model,
        ]);
    }

    /**
     * Low stock report
     */
    public function actionStokRendah()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Produk::find()
                ->where(['status' => 'aktif'])
                ->andWhere('stok <= stok_minimum')
                ->orderBy(['stok' => SORT_ASC]),
            'pagination' => [
                'pageSize' => 50,
            ],
        ]);

        return $this->render('stok-rendah', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Export products
     */
    public function actionExport()
    {
        $products = Produk::find()
            ->with(['kategori'])
            ->orderBy(['nama' => SORT_ASC])
            ->all();
        
        Yii::$app->response->format = \yii\web\Response::FORMAT_RAW;
        Yii::$app->response->headers->add('Content-Type', 'application/vnd.ms-excel');
        Yii::$app->response->headers->add('Content-Disposition', 'attachment; filename="data-produk-' . date('Y-m-d') . '.xls"');
        
        return $this->renderPartial('export', [
            'products' => $products,
        ]);
    }

    /**
     * Product categories management
     */
    public function actionKategori()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => KategoriProduk::find()->orderBy(['nama' => SORT_ASC]),
            'pagination' => ['pageSize' => 20],
        ]);

        return $this->render('kategori', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Create new category
     */
    public function actionCreateKategori()
    {
        $model = new KategoriProduk();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Kategori berhasil ditambahkan.');
            return $this->redirect(['kategori']);
        }

        return $this->render('create-kategori', [
            'model' => $model,
        ]);
    }

    /**
     * Finds the Produk model based on its primary key value.
     */
    protected function findModel($id)
    {
        if (($model = Produk::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}