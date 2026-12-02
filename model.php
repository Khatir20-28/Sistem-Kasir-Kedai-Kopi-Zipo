<?php

/**
 * PILAR 1: ABSTRACTION
 * Class induk abstrak yang menjadi kerangka dasar semua produk di kedai kopi.
 * Tidak bisa diinstansiasi langsung menjadi objek (new Menu() akan error).
 */
abstract class Menu {
    // PILAR 2: ENCAPSULATION
    // Properti dilindungi agar tidak bisa diubah sembarangan dari luar class.
    protected string $nama;
    protected int $hargaDasar;

    public function __construct(string $nama, int $hargaDasar) {
        $this->nama = $nama;
        $this->hargaDasar = $hargaDasar;
    }

    // Getter untuk membaca nama menu secara aman
    public function getNama(): string {
        return $this->nama;
    }

    // Getter untuk membaca harga dasar secara aman
    public function getHargaDasar(): int {
        return $this->hargaDasar;
    }

    // Method abstrak: wajib diimplementasikan oleh setiap class turunan
    abstract public function hitungSubtotal(int $jumlah): int;
    abstract public function getInfoVarian(): string;
}

/**
 * PILAR 3: INHERITANCE
 * Class Kopi mewarisi properti dan method dari class induk Menu.
 */
class Kopi extends Menu {
    private string $ukuran; // Regular atau Large

    public function __construct(string $nama, int $hargaDasar, string $ukuran) {
        // Memanggil constructor milik class induk (Menu)
        parent::__construct($nama, $hargaDasar);
        $this->ukuran = $ukuran;
    }

    /**
     * PILAR 4: POLYMORPHISM (Method Overriding)
     * Perhitungan harga khusus Kopi: jika ukuran 'Large', harga per gelas ditambah Rp 5.000.
     */
    public function hitungSubtotal(int $jumlah): int {
        $tambahan = ($this->ukuran === 'Large') ? 5000 : 0;
        return ($this->hargaDasar + $tambahan) * $jumlah;
    }

    public function getInfoVarian(): string {
        return "Ukuran: " . $this->ukuran;
    }
}

/**
 * PILAR 3: INHERITANCE
 * Class Snack juga mewarisi class induk Menu dengan atribut dan aturan harga berbeda.
 */
class Snack extends Menu {
    private bool $pakaiTopping;

    public function __construct(string $nama, int $hargaDasar, bool $pakaiTopping) {
        parent::__construct($nama, $hargaDasar);
        $this->pakaiTopping = $pakaiTopping;
    }

    /**
     * PILAR 4: POLYMORPHISM (Method Overriding)
     * Perhitungan harga khusus Snack: jika memakai ekstra topping, harga ditambah Rp 3.000.
     */
    public function hitungSubtotal(int $jumlah): int {
        $tambahan = $this->pakaiTopping ? 3000 : 0;
        return ($this->hargaDasar + $tambahan) * $jumlah;
    }

    public function getInfoVarian(): string {
        return $this->pakaiTopping ? "Ekstra Topping (+Rp 3.000)" : "Original";
    }
}
