<?php

abstract class KoleksiPerpustakaan
{
    protected string $judul;
    protected int $tahunTerbit;

    public function __construct(string $judul, int $tahunTerbit)
    {
        $this->judul = $judul;
        $this->tahunTerbit = $tahunTerbit;
    }

    abstract public function tampilkanInformasi(): void;
}

interface DapatDipinjam
{
    public function pinjam(): void;
    public function kembalikan(): void;
    public function getStatusPeminjaman(): string;
}

trait MencatatAktivitas
{
    private array $riwayatAktivitas = [];

    public function catatAktivitas(string $aktivitas): void
    {
        $waktu = date("Y-m-d H:i:s");
        $this->riwayatAktivitas[] = "[$waktu] $aktivitas";
    }

    public function tampilkanRiwayatAktivitas(): void
    {
        if (empty($this->riwayatAktivitas)) {
            echo "Belum ada aktivitas.<br>";
            return;
        }

        foreach ($this->riwayatAktivitas as $aktivitas) {
            echo "- $aktivitas<br>";
        }
    }
}

class Buku extends KoleksiPerpustakaan implements DapatDipinjam
{
    use MencatatAktivitas;

    private string $penulis;
    private bool $sedangDipinjam = false;

    public function __construct(string $judul, int $tahunTerbit, string $penulis)
    {
        parent::__construct($judul, $tahunTerbit);
        $this->penulis = $penulis;
    }

    public function tampilkanInformasi(): void
    {
        echo "Buku: {$this->judul} ({$this->tahunTerbit}) - Penulis: {$this->penulis}<br>";
        $this->catatAktivitas("Informasi buku ditampilkan");
    }

    public function pinjam(): void
    {
        if ($this->sedangDipinjam) {
            echo "Buku sedang dipinjam.<br>";
            return;
        }
        $this->sedangDipinjam = true;
        $this->catatAktivitas("Buku dipinjam");
    }

    public function kembalikan(): void
    {
        $this->sedangDipinjam = false;
        $this->catatAktivitas("Buku dikembalikan");
    }

    public function getStatusPeminjaman(): string
    {
        return $this->sedangDipinjam ? "Dipinjam" : "Tersedia";
    }
}

class Majalah extends KoleksiPerpustakaan
{
    use MencatatAktivitas;

    private int $edisi;

    public function __construct(string $judul, int $tahunTerbit, int $edisi)
    {
        parent::__construct($judul, $tahunTerbit);
        $this->edisi = $edisi;
    }

    public function tampilkanInformasi(): void
    {
        echo "Majalah: {$this->judul} ({$this->tahunTerbit}) - Edisi ke-{$this->edisi}<br>";
        $this->catatAktivitas("Informasi majalah ditampilkan");
    }
}

$buku1 = new Buku("Pemrograman Berorientasi Objek", 2024, "Budi Raharjo");
$buku2 = new Buku("Sistem Digital", 2023, "Rinaldi Munir");
$buku3 = new Buku("Struktur Data", 2024, "Abdul Kadir");
$majalah1 = new Majalah("Info Komputer", 2025, 10);

$buku1->tampilkanInformasi();
$buku1->pinjam();
$buku1->kembalikan();
$majalah1->tampilkanInformasi();
$buku2->tampilkanInformasi();
$buku3->tampilkanInformasi();

echo "<br>Riwayat Aktivitas Buku 1:<br>";
$buku1->tampilkanRiwayatAktivitas();

echo "<br>Riwayat Aktivitas Buku 2:<br>";
$buku2->tampilkanRiwayatAktivitas();

echo "<br>Riwayat Aktivitas Buku 3:<br>";
$buku3->tampilkanRiwayatAktivitas();

echo "<br>Riwayat Aktivitas Majalah 1:<br>";
$majalah1->tampilkanRiwayatAktivitas();