<?php

class Inventaris {
    private $dataProduk = [];

    public function __construct() {
        $this->dataProduk = [
            [
                "id" => 1,
                "nama_barang" => "NVIDIA RTX 4060",
                "kategori" => "GPU",
                "harga" => 5500000,
                "stok" => 5,
                "gambar" => "https://asset.msi.com/resize/image/global/product/product_1689728820bee4166c12b53c656c39ab1b81888843.png62405b38c58fe0f07fcef2367d8a9ba1/1024.png"
            ],
            [
                "id" => 2,
                "nama_barang" => "Intel Core i5-13600K",
                "kategori" => "CPU",
                "harga" => 4800000,
                "stok" => 10,
                "gambar" => "https://kkomputer.com/7079/intel-core-i5-13600k-51-ghz-14c20t-lga-1700-rl.jpg"
            ],
            [
                "id" => 3,
                "nama_barang" => "Logitech G Pro X",
                "kategori" => "Peripheral",
                "harga" => 1800000,
                "stok" => 15,
                "gambar" => "https://resource.logitechg.com/w_692,c_lpad,ar_4:3,q_auto,f_auto,dpr_1.0/d_transparent.gif/content/dam/gaming/en/products/pro-x-2-lightspeed/gallery/gallery-1-pro-x-2-lightspeed-gaming-headset-black.png?v=1"
            ],
            [
                "id" => 4,
                "nama_barang" => "Samsung 980 Pro 1TB",
                "kategori" => "Storage",
                "harga" => 1500000,
                "stok" => 20,
                "gambar" => "https://www.static-src.com/wcsstore/Indraprastha/images/catalog/full//catalog-image/107/MTA-97691237/samsung_ssd-samsung-980-pro-1tb-pcie-4-0-nvme_full02.jpg"
            ],
            [
                "id" => 5,
                "nama_barang" => "Corsair Vengeance 32GB",
                "kategori" => "RAM",
                "harga" => 1200000,
                "stok" => 8,
                "gambar" => "https://assets.corsair.com/image/upload/c_pad,q_auto,h_1024,w_1024,f_auto/products/Memory/vengeance-rgb-ddr5-blk-config/Gallery/Vengeance-RGB-DDR5-2UP-BLACK_01.webp"
            ]
        ];
    }

    public function tampilData() {
        return $this->dataProduk;
    }
}