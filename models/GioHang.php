<?php

class GioHang
{
    public $conn;

    public function __construct()
    {
        $this->conn = connectDB();
    }

    public function getGioHangFromUser($id)
    {
        try {
            $sql = 'SELECT * FROM gio_hangs 
                    WHERE tai_khoan_id = :tai_khoan_id
                    ORDER BY id DESC
                    LIMIT 1';

            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':tai_khoan_id' => $id]);

            return $stmt->fetch();
        } catch (Exception $e) {
            echo "Lỗi: " . $e->getMessage();
        }
    }

    public function getDetailGioHang($id)
    {
        try {
            $sql = 'SELECT chi_tiet_gio_hangs.*, san_phams.ten_san_pham, san_phams.hinh_anh, san_phams.gia_san_pham, san_phams.gia_khuyen_mai
        FROM chi_tiet_gio_hangs
        INNER JOIN san_phams ON chi_tiet_gio_hangs.san_pham_id = san_phams.id
        WHERE chi_tiet_gio_hangs.gio_hang_id = :gio_hang_id';

            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':gio_hang_id' => $id]);

            return $stmt->fetchAll();
        } catch (Exception $e) {
            echo "Lỗi: " . $e->getMessage();
        }
    }

    public function addGioHang($id)
    {
        try {
            // INSERT IGNORE: nếu đã tồn tại (do UNIQUE KEY) thì bỏ qua, không báo lỗi
            $sql = 'INSERT IGNORE INTO gio_hangs (tai_khoan_id) VALUES (:id)';
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':id' => $id]);

            $lastId = $this->conn->lastInsertId();

            // Nếu giỏ đã tồn tại trước đó, lastInsertId = 0 => query lại để lấy id đúng
            if (!$lastId) {
                $sqlGet = 'SELECT id FROM gio_hangs WHERE tai_khoan_id = :id';
                $stmtGet = $this->conn->prepare($sqlGet);
                $stmtGet->execute([':id' => $id]);
                $row = $stmtGet->fetch();
                return $row ? $row['id'] : false;
            }

            return $lastId;
        } catch (Exception $e) {
            echo "Lỗi: " . $e->getMessage();
        }
    }

    public function updateSoLuong($gio_hang_id, $san_pham_id, $so_luong)
    {
        try {
            $sql = 'UPDATE chi_tiet_gio_hangs
            SET so_luong = :so_luong
            WHERE gio_hang_id = :gio_hang_id AND san_pham_id = :san_pham_id
            ';
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':gio_hang_id' => $gio_hang_id, ':san_pham_id' => $san_pham_id, ':so_luong' => $so_luong]);

            return true;
        } catch (Exception $e) {
            echo "Lỗi: " . $e->getMessage();
        }
    }

    public function addDetailGioHang($gio_hang_id, $san_pham_id, $so_luong)
    {
        try {
            $sql = 'INSERT INTO chi_tiet_gio_hangs (gio_hang_id, san_pham_id, so_luong)
            VALUES (:gio_hang_id, :san_pham_id, :so_luong)
            ';
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':gio_hang_id' => $gio_hang_id, ':san_pham_id' => $san_pham_id, ':so_luong' => $so_luong]);

            return true;
        } catch (Exception $e) {
            echo "Lỗi: " . $e->getMessage();
        }
    }

    public function clearDetailGioHang($gioHangId)
    {
        try {
            $sql = 'DELETE FROM chi_tiet_gio_hangs WHERE gio_hang_id = :gio_hang_id';
            $stmt = $this->conn->prepare($sql);

            $stmt->execute([':gio_hang_id' => $gioHangId]);

            return true;
        } catch (Exception $e) {
            echo "Lỗi: " . $e->getMessage();
        }
    }

    public function clearGioHang($taiKhoanId)
    {
        try {
            $sql = 'DELETE FROM gio_hangs WHERE tai_khoan_id = :tai_khoan_id';
            $stmt = $this->conn->prepare($sql);

            $stmt->execute([':tai_khoan_id' => $taiKhoanId]);

            return true;
        } catch (Exception $e) {
            echo "Lỗi: " . $e->getMessage();
        }
    }

    public function deleteSanPhamKhoiGioHang($gio_hang_id, $san_pham_id)
    {
        try {
            $sql = 'DELETE FROM chi_tiet_gio_hangs 
                    WHERE gio_hang_id = :gio_hang_id 
                    AND san_pham_id = :san_pham_id';

            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':gio_hang_id' => $gio_hang_id,
                ':san_pham_id' => $san_pham_id
            ]);

            return true;
        } catch (Exception $e) {
            echo "Lỗi: " . $e->getMessage();
        }
    }

    public function getChiTietBySanPham($gio_hang_id, $san_pham_id)
    {
        try {
            $sql = 'SELECT * FROM chi_tiet_gio_hangs 
                WHERE gio_hang_id = :gio_hang_id 
                AND san_pham_id = :san_pham_id';

            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':gio_hang_id' => $gio_hang_id,
                ':san_pham_id' => $san_pham_id
            ]);

            return $stmt->fetch();
        } catch (Exception $e) {
            echo "Lỗi: " . $e->getMessage();
        }
    }

    public function themHoacCongDonSanPham($gio_hang_id, $san_pham_id, $so_luong)
    {
        try {
            // Dùng INSERT ... ON DUPLICATE KEY UPDATE để tránh lỗi UNIQUE KEY
            // và đảm bảo luôn thêm hoặc cộng dồn đúng
            $sql = 'INSERT INTO chi_tiet_gio_hangs (gio_hang_id, san_pham_id, so_luong)
                    VALUES (:gio_hang_id, :san_pham_id, :so_luong)
                    ON DUPLICATE KEY UPDATE so_luong = so_luong + :so_luong2';

            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                ':gio_hang_id' => $gio_hang_id,
                ':san_pham_id' => $san_pham_id,
                ':so_luong'    => $so_luong,
                ':so_luong2'   => $so_luong,
            ]);
        } catch (Exception $e) {
            echo "Lỗi: " . $e->getMessage();
        }
    }
}