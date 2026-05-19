<?php

class AdminBinhLuanController
{
    public $modelBinhLuan;

    public function __construct()
    {
        $this->modelBinhLuan = new AdminBinhLuan();
    }

    public function danhSachBinhLuan()
    {
        $listBinhLuan = $this->modelBinhLuan->getAllBinhLuan();
        require_once './views/binhluan/listBinhLuan.php';
    }

    public function duyetBinhLuan()
    {
        $id = $_GET['id'] ?? 0;
        $this->modelBinhLuan->updateTrangThaiBinhLuan($id, 1);

        header("Location: " . BASE_URL_ADMIN . '?act=binh-luan');
        exit();
    }

    public function anBinhLuan()
    {
        $id = $_GET['id'] ?? 0;
        $this->modelBinhLuan->updateTrangThaiBinhLuan($id, 2);

        header("Location: " . BASE_URL_ADMIN . '?act=binh-luan');
        exit();
    }

    public function xoaBinhLuan()
    {
        $id = $_GET['id'] ?? 0;
        $this->modelBinhLuan->deleteBinhLuan($id);

        header("Location: " . BASE_URL_ADMIN . '?act=binh-luan');
        exit();
    }
}