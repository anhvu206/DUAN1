<?php

class TaiKhoan
{
    public $conn;

    public function __construct()
    {
        $this->conn = connectDB();
    }
    public function checkLogin($email, $mat_khau)
    {
        try {
            $sql = "SELECT * FROM tai_khoans WHERE email = :email LIMIT 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();

            if (!$user) {
                return "Bạn nhập sai thông tin mật khẩu hoặc tài khoản";
            }

            if (!password_verify($mat_khau, $user['mat_khau'])) {
                return "Bạn nhập sai thông tin mật khẩu hoặc tài khoản";
            }

            if ($user['chuc_vu_id'] != 2) {
                return "Tài khoản không có quyền đăng nhập";
            }

            if ($user['trang_thai'] != 1) {
                return "Tài khoản bị cấm";
            }

            return $user; // trả về cả mảng user
        } catch (Exception $e) {
            echo "Lỗi " . $e->getMessage();
            return false;
        }
    }

    public function getTaiKhoanFromEmail($email)
    {
        try {
            $sql = 'SELECT * FROM tai_khoans WHERE email = :email';

            $stmt = $this->conn->prepare($sql);

            $stmt->execute([
                ':email' => $email
            ]);

            return $stmt->fetch();
        } catch (Exception $e) {
            echo "lỗi" . $e->getMessage();
        }
    }
    public function register($ten, $email, $password)
    {
        try {
            $sqlCheck = "SELECT * FROM tai_khoans WHERE email = :email";
            $stmt = $this->conn->prepare($sqlCheck);
            $stmt->execute([':email' => $email]);

            if ($stmt->fetch()) {
                $_SESSION['error'] = "Email đã tồn tại";
                return false;
            }

            $sql = "INSERT INTO tai_khoans 
        (ho_ten, email, mat_khau, chuc_vu_id, trang_thai) 
        VALUES (:ten, :email, :mat_khau, 2, 1)";

            $stmt = $this->conn->prepare($sql);

            return $stmt->execute([
                ':ten' => $ten,
                ':email' => $email,
                ':mat_khau' => password_hash($password, PASSWORD_DEFAULT)
            ]);
        } catch (Exception $e) {
            echo "Lỗi: " . $e->getMessage();
            die;
        }
    }
}
