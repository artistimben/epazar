<?php

return [
    'categories' => [
        'elektronik' => [
            'name' => 'Elektronik',
            'icon' => 'bi-laptop',
            'subcategories' => [
                'bilgisayar' => [
                    'name' => 'Bilgisayar',
                    'attributes' => [
                        'marka' => ['type' => 'select', 'required' => true, 'options' => ['Apple', 'Dell', 'HP', 'Lenovo', 'Asus', 'MSI', 'Acer']],
                        'islemci' => ['type' => 'select', 'required' => true, 'options' => ['Intel i3', 'Intel i5', 'Intel i7', 'Intel i9', 'AMD Ryzen 3', 'AMD Ryzen 5', 'AMD Ryzen 7', 'AMD Ryzen 9']],
                        'ram' => ['type' => 'select', 'required' => true, 'options' => ['4GB', '8GB', '16GB', '32GB', '64GB']],
                        'depolama' => ['type' => 'select', 'required' => true, 'options' => ['128GB SSD', '256GB SSD', '512GB SSD', '1TB SSD', '2TB SSD', '1TB HDD', '2TB HDD']],
                        'ekran_boyutu' => ['type' => 'select', 'required' => true, 'options' => ['11"', '13"', '14"', '15"', '17"', '21"', '24"', '27"', '32"']],
                        'isletim_sistemi' => ['type' => 'select', 'required' => true, 'options' => ['Windows 11', 'Windows 10', 'macOS', 'Linux', 'Chrome OS']],
                        'grafik_karti' => ['type' => 'select', 'required' => false, 'options' => ['Entegre', 'NVIDIA GTX 1650', 'NVIDIA GTX 1660', 'NVIDIA RTX 3060', 'NVIDIA RTX 3070', 'NVIDIA RTX 3080', 'AMD Radeon RX 6600', 'AMD Radeon RX 6700']],
                        'renk' => ['type' => 'select', 'required' => false, 'options' => ['Siyah', 'Beyaz', 'Gümüş', 'Altın', 'Gri', 'Mavi', 'Kırmızı']]
                    ]
                ],
                'telefon' => [
                    'name' => 'Telefon',
                    'attributes' => [
                        'marka' => ['type' => 'select', 'required' => true, 'options' => ['Apple', 'Samsung', 'Huawei', 'Xiaomi', 'Oppo', 'Vivo', 'OnePlus', 'Google']],
                        'model' => ['type' => 'text', 'required' => true, 'placeholder' => 'Örn: iPhone 15 Pro Max'],
                        'depolama' => ['type' => 'select', 'required' => true, 'options' => ['64GB', '128GB', '256GB', '512GB', '1TB']],
                        'renk' => ['type' => 'select', 'required' => true, 'options' => ['Siyah', 'Beyaz', 'Gümüş', 'Altın', 'Mavi', 'Kırmızı', 'Mor', 'Yeşil']],
                        'ekran_boyutu' => ['type' => 'select', 'required' => true, 'options' => ['5.4"', '6.1"', '6.7"', '6.9"']],
                        'kamera' => ['type' => 'select', 'required' => false, 'options' => ['12MP', '48MP', '64MP', '108MP', '200MP']],
                        'batarya' => ['type' => 'text', 'required' => false, 'placeholder' => 'Örn: 4000mAh'],
                        'isletim_sistemi' => ['type' => 'select', 'required' => true, 'options' => ['iOS', 'Android']]
                    ]
                ],
                'tablet' => [
                    'name' => 'Tablet',
                    'attributes' => [
                        'marka' => ['type' => 'select', 'required' => true, 'options' => ['Apple', 'Samsung', 'Huawei', 'Lenovo', 'Microsoft', 'Amazon']],
                        'model' => ['type' => 'text', 'required' => true, 'placeholder' => 'Örn: iPad Air 5'],
                        'ekran_boyutu' => ['type' => 'select', 'required' => true, 'options' => ['7"', '8"', '9"', '10"', '11"', '12"', '13"']],
                        'depolama' => ['type' => 'select', 'required' => true, 'options' => ['32GB', '64GB', '128GB', '256GB', '512GB', '1TB']],
                        'renk' => ['type' => 'select', 'required' => true, 'options' => ['Siyah', 'Beyaz', 'Gümüş', 'Altın', 'Gri', 'Mavi', 'Pembe']],
                        'wifi' => ['type' => 'checkbox', 'required' => false, 'label' => 'WiFi Desteği'],
                        'cellular' => ['type' => 'checkbox', 'required' => false, 'label' => 'Cellular Desteği']
                    ]
                ],
                'kulaklik' => [
                    'name' => 'Kulaklık',
                    'attributes' => [
                        'marka' => ['type' => 'select', 'required' => true, 'options' => ['Apple', 'Sony', 'Bose', 'Sennheiser', 'JBL', 'Beats', 'Samsung', 'Huawei']],
                        'tip' => ['type' => 'select', 'required' => true, 'options' => ['Kablolu', 'Kablosuz', 'True Wireless', 'Over-Ear', 'On-Ear', 'In-Ear']],
                        'renk' => ['type' => 'select', 'required' => true, 'options' => ['Siyah', 'Beyaz', 'Gümüş', 'Altın', 'Mavi', 'Kırmızı', 'Yeşil', 'Pembe']],
                        'noise_cancelling' => ['type' => 'checkbox', 'required' => false, 'label' => 'Gürültü Engelleme'],
                        'mikrofon' => ['type' => 'checkbox', 'required' => false, 'label' => 'Mikrofon'],
                        'batarya_suresi' => ['type' => 'text', 'required' => false, 'placeholder' => 'Örn: 30 saat']
                    ]
                ]
            ]
        ],
        'giyim' => [
            'name' => 'Giyim',
            'icon' => 'bi-person',
            'subcategories' => [
                'kadin_giyim' => [
                    'name' => 'Kadın Giyim',
                    'attributes' => [
                        'kategori' => ['type' => 'select', 'required' => true, 'options' => ['Elbise', 'Gömlek', 'Tişört', 'Pantolon', 'Jean', 'Etek', 'Kazak', 'Hırka', 'Mont', 'Ceket']],
                        'beden' => ['type' => 'select', 'required' => true, 'options' => ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL']],
                        'renk' => ['type' => 'select', 'required' => true, 'options' => ['Siyah', 'Beyaz', 'Kırmızı', 'Mavi', 'Yeşil', 'Sarı', 'Pembe', 'Mor', 'Turuncu', 'Kahverengi', 'Gri', 'Lacivert']],
                        'malzeme' => ['type' => 'select', 'required' => false, 'options' => ['Pamuk', 'Polyester', 'Yün', 'İpek', 'Keten', 'Denim', 'Deri', 'Suni Deri']],
                        'sezon' => ['type' => 'select', 'required' => false, 'options' => ['Yaz', 'Kış', 'İlkbahar', 'Sonbahar', 'Dört Mevsim']],
                        'yas_grubu' => ['type' => 'select', 'required' => false, 'options' => ['18-25', '26-35', '36-45', '46-55', '55+']]
                    ]
                ],
                'erkek_giyim' => [
                    'name' => 'Erkek Giyim',
                    'attributes' => [
                        'kategori' => ['type' => 'select', 'required' => true, 'options' => ['Gömlek', 'Tişört', 'Pantolon', 'Jean', 'Kazak', 'Hırka', 'Mont', 'Ceket', 'Şort', 'Takım Elbise']],
                        'beden' => ['type' => 'select', 'required' => true, 'options' => ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL']],
                        'renk' => ['type' => 'select', 'required' => true, 'options' => ['Siyah', 'Beyaz', 'Kırmızı', 'Mavi', 'Yeşil', 'Sarı', 'Pembe', 'Mor', 'Turuncu', 'Kahverengi', 'Gri', 'Lacivert']],
                        'malzeme' => ['type' => 'select', 'required' => false, 'options' => ['Pamuk', 'Polyester', 'Yün', 'İpek', 'Keten', 'Denim', 'Deri', 'Suni Deri']],
                        'sezon' => ['type' => 'select', 'required' => false, 'options' => ['Yaz', 'Kış', 'İlkbahar', 'Sonbahar', 'Dört Mevsim']],
                        'yas_grubu' => ['type' => 'select', 'required' => false, 'options' => ['18-25', '26-35', '36-45', '46-55', '55+']]
                    ]
                ],
                'cocuk_giyim' => [
                    'name' => 'Çocuk Giyim',
                    'attributes' => [
                        'kategori' => ['type' => 'select', 'required' => true, 'options' => ['Elbise', 'Gömlek', 'Tişört', 'Pantolon', 'Jean', 'Etek', 'Kazak', 'Hırka', 'Mont', 'Ceket']],
                        'yas_grubu' => ['type' => 'select', 'required' => true, 'options' => ['0-2 Yaş', '3-5 Yaş', '6-8 Yaş', '9-11 Yaş', '12-14 Yaş', '15-17 Yaş']],
                        'cinsiyet' => ['type' => 'select', 'required' => true, 'options' => ['Kız', 'Erkek', 'Unisex']],
                        'renk' => ['type' => 'select', 'required' => true, 'options' => ['Siyah', 'Beyaz', 'Kırmızı', 'Mavi', 'Yeşil', 'Sarı', 'Pembe', 'Mor', 'Turuncu', 'Kahverengi', 'Gri', 'Lacivert']],
                        'malzeme' => ['type' => 'select', 'required' => false, 'options' => ['Pamuk', 'Polyester', 'Yün', 'İpek', 'Keten', 'Denim', 'Deri', 'Suni Deri']]
                    ]
                ]
            ]
        ],
        'ayakkabi' => [
            'name' => 'Ayakkabı',
            'icon' => 'bi-boot',
            'subcategories' => [
                'kadin_ayakkabi' => [
                    'name' => 'Kadın Ayakkabı',
                    'attributes' => [
                        'tip' => ['type' => 'select', 'required' => true, 'options' => ['Spor Ayakkabı', 'Topuklu', 'Babet', 'Sandalet', 'Bot', 'Çizme', 'Terlik', 'Sneaker']],
                        'numara' => ['type' => 'select', 'required' => true, 'options' => ['35', '36', '37', '38', '39', '40', '41', '42', '43', '44']],
                        'renk' => ['type' => 'select', 'required' => true, 'options' => ['Siyah', 'Beyaz', 'Kırmızı', 'Mavi', 'Yeşil', 'Sarı', 'Pembe', 'Mor', 'Turuncu', 'Kahverengi', 'Gri', 'Lacivert']],
                        'malzeme' => ['type' => 'select', 'required' => false, 'options' => ['Deri', 'Suni Deri', 'Kumaş', 'Sentetik', 'Kauçuk', 'Kösele']],
                        'topuk_yuksekligi' => ['type' => 'select', 'required' => false, 'options' => ['Düz', '1-3 cm', '4-6 cm', '7-9 cm', '10+ cm']],
                        'sezon' => ['type' => 'select', 'required' => false, 'options' => ['Yaz', 'Kış', 'İlkbahar', 'Sonbahar', 'Dört Mevsim']]
                    ]
                ],
                'erkek_ayakkabi' => [
                    'name' => 'Erkek Ayakkabı',
                    'attributes' => [
                        'tip' => ['type' => 'select', 'required' => true, 'options' => ['Spor Ayakkabı', 'Klasik', 'Bot', 'Sandalet', 'Terlik', 'Sneaker', 'Loafer', 'Oxford']],
                        'numara' => ['type' => 'select', 'required' => true, 'options' => ['38', '39', '40', '41', '42', '43', '44', '45', '46', '47', '48']],
                        'renk' => ['type' => 'select', 'required' => true, 'options' => ['Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Lacivert', 'Kırmızı', 'Mavi', 'Yeşil']],
                        'malzeme' => ['type' => 'select', 'required' => false, 'options' => ['Deri', 'Suni Deri', 'Kumaş', 'Sentetik', 'Kauçuk', 'Kösele']],
                        'sezon' => ['type' => 'select', 'required' => false, 'options' => ['Yaz', 'Kış', 'İlkbahar', 'Sonbahar', 'Dört Mevsim']]
                    ]
                ],
                'cocuk_ayakkabi' => [
                    'name' => 'Çocuk Ayakkabı',
                    'attributes' => [
                        'tip' => ['type' => 'select', 'required' => true, 'options' => ['Spor Ayakkabı', 'Sandalet', 'Bot', 'Terlik', 'Sneaker', 'Klasik']],
                        'yas_grubu' => ['type' => 'select', 'required' => true, 'options' => ['0-2 Yaş', '3-5 Yaş', '6-8 Yaş', '9-11 Yaş', '12-14 Yaş']],
                        'cinsiyet' => ['type' => 'select', 'required' => true, 'options' => ['Kız', 'Erkek', 'Unisex']],
                        'renk' => ['type' => 'select', 'required' => true, 'options' => ['Siyah', 'Beyaz', 'Kırmızı', 'Mavi', 'Yeşil', 'Sarı', 'Pembe', 'Mor', 'Turuncu', 'Kahverengi', 'Gri', 'Lacivert']],
                        'malzeme' => ['type' => 'select', 'required' => false, 'options' => ['Deri', 'Suni Deri', 'Kumaş', 'Sentetik', 'Kauçuk']]
                    ]
                ]
            ]
        ],
        'ev_yasam' => [
            'name' => 'Ev & Yaşam',
            'icon' => 'bi-house',
            'subcategories' => [
                'mobilya' => [
                    'name' => 'Mobilya',
                    'attributes' => [
                        'kategori' => ['type' => 'select', 'required' => true, 'options' => ['Koltuk', 'Kanepe', 'Yatak', 'Dolap', 'Masa', 'Sandalye', 'Sehpa', 'Kitaplık', 'TV Ünitesi']],
                        'malzeme' => ['type' => 'select', 'required' => true, 'options' => ['Ahşap', 'MDF', 'Cam', 'Metal', 'Deri', 'Kumaş', 'Plastik', 'Rattan']],
                        'renk' => ['type' => 'select', 'required' => true, 'options' => ['Kahverengi', 'Siyah', 'Beyaz', 'Gri', 'Kırmızı', 'Mavi', 'Yeşil', 'Sarı', 'Pembe', 'Mor']],
                        'boyut' => ['type' => 'text', 'required' => false, 'placeholder' => 'Örn: 200x100x80 cm'],
                        'stil' => ['type' => 'select', 'required' => false, 'options' => ['Modern', 'Klasik', 'Vintage', 'Minimalist', 'Rustik', 'Endüstriyel']]
                    ]
                ],
                'mutfak' => [
                    'name' => 'Mutfak',
                    'attributes' => [
                        'kategori' => ['type' => 'select', 'required' => true, 'options' => ['Tencere', 'Tava', 'Tabak', 'Bardak', 'Çatal', 'Kaşık', 'Bıçak', 'Mikser', 'Blender', 'Kahve Makinesi']],
                        'malzeme' => ['type' => 'select', 'required' => true, 'options' => ['Çelik', 'Alüminyum', 'Seramik', 'Cam', 'Plastik', 'Bambu', 'Ahşap']],
                        'renk' => ['type' => 'select', 'required' => false, 'options' => ['Beyaz', 'Siyah', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Pembe']],
                        'kapasite' => ['type' => 'text', 'required' => false, 'placeholder' => 'Örn: 2 Litre'],
                        'enerji_sinifi' => ['type' => 'select', 'required' => false, 'options' => ['A+++', 'A++', 'A+', 'A', 'B', 'C', 'D']]
                    ]
                ],
                'dekorasyon' => [
                    'name' => 'Dekorasyon',
                    'attributes' => [
                        'kategori' => ['type' => 'select', 'required' => true, 'options' => ['Tablo', 'Vazo', 'Mum', 'Ayna', 'Saat', 'Halı', 'Perde', 'Yastık', 'Çiçek', 'Hediyelik']],
                        'malzeme' => ['type' => 'select', 'required' => false, 'options' => ['Ahşap', 'Metal', 'Cam', 'Seramik', 'Tekstil', 'Plastik', 'Kağıt']],
                        'renk' => ['type' => 'select', 'required' => true, 'options' => ['Siyah', 'Beyaz', 'Kırmızı', 'Mavi', 'Yeşil', 'Sarı', 'Pembe', 'Mor', 'Turuncu', 'Kahverengi', 'Gri', 'Lacivert']],
                        'boyut' => ['type' => 'text', 'required' => false, 'placeholder' => 'Örn: 30x20 cm'],
                        'stil' => ['type' => 'select', 'required' => false, 'options' => ['Modern', 'Klasik', 'Vintage', 'Minimalist', 'Rustik', 'Bohem']]
                    ]
                ]
            ]
        ],
        'spor' => [
            'name' => 'Spor',
            'icon' => 'bi-trophy',
            'subcategories' => [
                'fitness' => [
                    'name' => 'Fitness',
                    'attributes' => [
                        'kategori' => ['type' => 'select', 'required' => true, 'options' => ['Dambıl', 'Halter', 'Koşu Bandı', 'Bisiklet', 'Eliptik', 'Ağırlık', 'Mat', 'Yoga Bloğu']],
                        'agirlik' => ['type' => 'text', 'required' => false, 'placeholder' => 'Örn: 10 kg'],
                        'malzeme' => ['type' => 'select', 'required' => false, 'options' => ['Çelik', 'Alüminyum', 'Kauçuk', 'Plastik', 'Ahşap', 'Kumaş']],
                        'renk' => ['type' => 'select', 'required' => false, 'options' => ['Siyah', 'Beyaz', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Pembe']],
                        'yas_grubu' => ['type' => 'select', 'required' => false, 'options' => ['Çocuk', 'Genç', 'Yetişkin', 'Yaşlı']]
                    ]
                ],
                'outdoor' => [
                    'name' => 'Outdoor',
                    'attributes' => [
                        'kategori' => ['type' => 'select', 'required' => true, 'options' => ['Çadır', 'Uyku Tulumu', 'Sırt Çantası', 'Ayakkabı', 'Giyim', 'Kamp Malzemeleri', 'Trekking']],
                        'malzeme' => ['type' => 'select', 'required' => false, 'options' => ['Naylon', 'Polyester', 'Gore-Tex', 'Deri', 'Kumaş', 'Alüminyum', 'Çelik']],
                        'renk' => ['type' => 'select', 'required' => true, 'options' => ['Siyah', 'Beyaz', 'Gri', 'Mavi', 'Yeşil', 'Kahverengi', 'Turuncu', 'Kırmızı']],
                        'kapasite' => ['type' => 'text', 'required' => false, 'placeholder' => 'Örn: 4 Kişilik'],
                        'su_gecirmez' => ['type' => 'checkbox', 'required' => false, 'label' => 'Su Geçirmez']
                    ]
                ],
                'takim_sporlari' => [
                    'name' => 'Takım Sporları',
                    'attributes' => [
                        'spor' => ['type' => 'select', 'required' => true, 'options' => ['Futbol', 'Basketbol', 'Voleybol', 'Tenis', 'Badminton', 'Hokey', 'Rugby']],
                        'kategori' => ['type' => 'select', 'required' => true, 'options' => ['Top', 'Forma', 'Ayakkabı', 'Ekipman', 'Aksesuar']],
                        'beden' => ['type' => 'select', 'required' => false, 'options' => ['XS', 'S', 'M', 'L', 'XL', 'XXL']],
                        'renk' => ['type' => 'select', 'required' => true, 'options' => ['Siyah', 'Beyaz', 'Kırmızı', 'Mavi', 'Yeşil', 'Sarı', 'Turuncu', 'Mor']],
                        'yas_grubu' => ['type' => 'select', 'required' => false, 'options' => ['Çocuk', 'Genç', 'Yetişkin']]
                    ]
                ]
            ]
        ]
    ]
];
