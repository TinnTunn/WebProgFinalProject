<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (User::count() == 0) {
            $this->seedData();
        }

        $this->seedTestAccounts();
        $this->fillDemoAddresses();
        $this->extendDemoMenus();
        $this->attachSeedImages();
    }

    private function fillDemoAddresses(): void
    {
        $addresses = [
            'admin@binusave.test' => 'Jl. Kyai H. Syahdan No. 9, Palmerah',
            'sari@binusave.test' => 'Jl. Kemanggisan Raya No. 12, Kemanggisan',
            'budi@binusave.test' => 'Jl. Palmerah Utara No. 45, Palmerah',
            'joko@binusave.test' => 'Jl. Kebon Jeruk Raya No. 88, Kebon Jeruk',
            'dewi@binusave.test' => 'Jl. S. Parman No. 7, Slipi',
            'andi@binusave.test' => 'Jl. Anggrek Cakra No. 5, Kemanggisan',
            'citra@binusave.test' => 'Jl. Rawa Belong No. 21, Palmerah',
            'usertest@binusave.test' => 'Jl. Kemanggisan Ilir No. 10, Kemanggisan',
            'bisnis@binusave.test' => 'Jl. Kyai H. Syahdan No. 9, Kemanggisan',
        ];

        foreach ($addresses as $email => $address) {
            User::where('email', $email)->whereNull('address')->update(['address' => $address]);
        }
    }

    private function extendDemoMenus(): void
    {
        $demoStores = ['Warung Nasi Bu Sari', 'Roti & Kue Pak Budi', 'Bakmi Mas Joko', 'Kopi & Donat Kak Dewi'];

        $menus = Menu::whereHas('store', fn ($q) => $q->whereIn('name', $demoStores))
            ->where('pickup_end', '<', now()->addMonth())
            ->get();

        foreach ($menus as $menu) {
            $menu->update([
                'pickup_start' => now()->setTime($menu->pickup_start->hour, 0),
                'pickup_end' => now()->addMonths(6)->setTime($menu->pickup_end->hour, 0),
            ]);
        }
    }

    private function seedTestAccounts(): void
    {
        User::firstOrCreate(['email' => 'usertest@binusave.test'], [
            'name' => 'User Test',
            'phone' => '081200000030',
            'password' => 'password123',
            'role' => 'pembeli',
        ]);

        $owner = User::firstOrCreate(['email' => 'bisnis@binusave.test'], [
            'name' => 'Pemilik Bisnis',
            'phone' => '081200000031',
            'password' => 'password123',
            'role' => 'penjual',
        ]);

        Store::firstOrCreate(['user_id' => $owner->id], [
            'name' => 'Toko Uji Coba',
            'address' => 'Jl. Kyai H. Syahdan No. 9',
            'area' => 'Kemanggisan',
            'latitude' => -6.2006000,
            'longitude' => 106.7820000,
            'phone' => $owner->phone,
            'description' => 'Toko untuk uji coba pengguna. Silakan tambah menu sendiri.',
        ]);
    }

    private function attachSeedImages(): void
    {
        $storeFiles = [
            'Warung Nasi Bu Sari' => 'warung-nasi-bu-sari',
            'Roti & Kue Pak Budi' => 'roti-kue-pak-budi',
            'Bakmi Mas Joko' => 'bakmi-mas-joko',
            'Kopi & Donat Kak Dewi' => 'kopi-donat-kak-dewi',
        ];

        foreach ($storeFiles as $name => $file) {
            $path = $this->findSeedImage('store', $file);
            if ($path) {
                Store::where('name', $name)->whereNull('logo')->update(['logo' => $path]);
            }
        }

        $menuFiles = [
            'Nasi Ayam Bakar' => 'nasi-ayam-bakar',
            'Nasi Telur Balado' => 'nasi-telur-balado',
            'Roti Sobek Cokelat' => 'roti-sobek-cokelat',
            'Paket Kue Basah (isi 3)' => 'kue-basah',
            'Bakmi Ayam' => 'bakmi-ayam',
            'Pangsit Goreng (isi 5)' => 'pangsit-goreng',
            'Donat Gula (isi 3)' => 'donat-gula',
            'Es Kopi Susu' => 'es-kopi-susu',
        ];

        foreach ($menuFiles as $name => $file) {
            $path = $this->findSeedImage('menu', $file);
            if ($path) {
                Menu::where('name', $name)->whereNull('photo')->update(['photo' => $path]);
            }
        }
    }

    private function findSeedImage($folder, $file)
    {
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            if (file_exists(public_path("images/seed/$folder/$file.$ext"))) {
                return "seed/$folder/$file.$ext";
            }
        }

        return null;
    }

    private function seedData(): void
    {
        User::create([
            'name' => 'Admin BinuSave',
            'email' => 'admin@binusave.test',
            'phone' => '081200000001',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $sellers = [];
        foreach ([['Bu Sari', 'sari'], ['Pak Budi', 'budi'], ['Mas Joko', 'joko'], ['Kak Dewi', 'dewi']] as $i => $s) {
            $sellers[] = User::create([
                'name' => $s[0],
                'email' => $s[1].'@binusave.test',
                'phone' => '08120000001'.$i,
                'password' => 'password123',
                'role' => 'penjual',
            ]);
        }

        $andi = User::create([
            'name' => 'Andi',
            'email' => 'andi@binusave.test',
            'phone' => '081200000020',
            'password' => 'password123',
            'role' => 'pembeli',
        ]);

        User::create([
            'name' => 'Citra',
            'email' => 'citra@binusave.test',
            'phone' => '081200000021',
            'password' => 'password123',
            'role' => 'pembeli',
        ]);

        $storeData = [
            ['Warung Nasi Bu Sari', 'Jl. Kemanggisan Raya No. 12', 'Kemanggisan', -6.1957000, 106.7868000, 'Nasi rames dan lauk rumahan.'],
            ['Roti & Kue Pak Budi', 'Jl. Palmerah Utara No. 45', 'Palmerah', -6.2074000, 106.7975000, 'Roti, kue basah, dan pastry.'],
            ['Bakmi Mas Joko', 'Jl. Kebon Jeruk Raya No. 88', 'Kebon Jeruk', -6.1917000, 106.7695000, 'Bakmi ayam dan pangsit.'],
            ['Kopi & Donat Kak Dewi', 'Jl. S. Parman No. 7', 'Slipi', -6.1993000, 106.8000000, 'Kopi, donat, dan roti isi.'],
        ];

        $stores = [];
        foreach ($storeData as $i => $d) {
            $stores[] = Store::create([
                'user_id' => $sellers[$i]->id,
                'name' => $d[0],
                'address' => $d[1],
                'area' => $d[2],
                'latitude' => $d[3],
                'longitude' => $d[4],
                'phone' => $sellers[$i]->phone,
                'description' => $d[5],
            ]);
        }

        $nasi = Category::create(['name' => 'Nasi & Lauk']);
        $roti = Category::create(['name' => 'Roti & Kue']);
        $mie = Category::create(['name' => 'Mie']);
        $minum = Category::create(['name' => 'Minuman']);
        Category::create(['name' => 'Buah & Salad']);

        $menus = [
            [0, $nasi, 'Nasi Ayam Bakar', 22000, 12000, 6, 1],
            [0, $nasi, 'Nasi Telur Balado', 15000, 8000, 8, 1],
            [1, $roti, 'Roti Sobek Cokelat', 18000, 9000, 5, 2],
            [1, $roti, 'Paket Kue Basah (isi 3)', 12000, 6000, 10, 2],
            [2, $mie, 'Bakmi Ayam', 20000, 11000, 4, 1],
            [2, $mie, 'Pangsit Goreng (isi 5)', 15000, 7000, 6, 1],
            [3, $roti, 'Donat Gula (isi 3)', 15000, 7500, 9, 3],
            [3, $minum, 'Es Kopi Susu', 18000, 10000, 5, 3],
        ];

        foreach ($menus as $m) {

            Menu::create([
                'store_id' => $stores[$m[0]]->id,
                'category_id' => $m[1]->id,
                'name' => $m[2],
                'description' => 'Masih layak makan, dibuat hari ini.',
                'normal_price' => $m[3],
                'price' => $m[4],
                'stock' => $m[5],
                'pickup_start' => now()->setTime(16 + $m[6], 0),
                'pickup_end' => now()->addMonths(6)->setTime(17 + $m[6], 0),
            ]);
        }

        $menu1 = Menu::first();
        Order::create([
            'code' => 'BS-DEMO01',
            'user_id' => $andi->id,
            'menu_id' => $menu1->id,
            'qty' => 2,
            'price' => $menu1->price,
            'total' => $menu1->price * 2,
            'status' => 'diambil',
        ]);
        $menu1->decrement('stock', 2);

        $menu2 = Menu::find(3);
        Order::create([
            'code' => 'BS-DEMO02',
            'user_id' => $andi->id,
            'menu_id' => $menu2->id,
            'qty' => 1,
            'price' => $menu2->price,
            'total' => $menu2->price,
            'status' => 'menunggu',
            'note' => 'Saya ambil sepulang kuliah',
        ]);
        $menu2->decrement('stock', 1);
    }
}
