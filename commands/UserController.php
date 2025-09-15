<?php

namespace app\commands;

use Yii;
use yii\console\Controller;
use app\models\Pengguna;

/**
 * Console command for user management
 */
class UserController extends Controller
{
    /**
     * Create admin user with proper password hash
     */
    public function actionCreateAdmin()
    {
        // Check if admin already exists
        $admin = Pengguna::findOne(['nama_pengguna' => 'admin']);
        
        if ($admin) {
            echo "Admin user already exists. Updating password...\n";
        } else {
            echo "Creating new admin user...\n";
            $admin = new Pengguna();
            $admin->nama_pengguna = 'admin';
            $admin->email = 'admin@koperasi.com';
            $admin->peran = 'admin';
            $admin->status = Pengguna::STATUS_AKTIF;
        }
        
        // Set password with proper hash
        $admin->setPassword('admin');
        $admin->generateAuthKey();
        
        if ($admin->save()) {
            echo "Admin user created/updated successfully!\n";
            echo "Username: admin\n";
            echo "Password: admin\n";
            echo "Password hash: " . $admin->kata_sandi_hash . "\n";
        } else {
            echo "Error creating admin user:\n";
            print_r($admin->errors);
        }
    }
    
    /**
     * List all users
     */
    public function actionList()
    {
        $users = Pengguna::find()->all();
        
        echo "All users:\n";
        echo str_pad("ID", 5) . str_pad("Username", 15) . str_pad("Email", 25) . str_pad("Role", 10) . "Status\n";
        echo str_repeat("-", 70) . "\n";
        
        foreach ($users as $user) {
            echo str_pad($user->id, 5) . 
                 str_pad($user->nama_pengguna, 15) . 
                 str_pad($user->email, 25) . 
                 str_pad($user->peran, 10) . 
                 $user->status . "\n";
        }
    }
}