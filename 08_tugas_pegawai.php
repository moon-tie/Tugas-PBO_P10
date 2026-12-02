<?php
class Pegawai {
    private $nip;
    private $nama;

    public function __construct($nip, $nama) {
        $this->nip = $nip;
        $this->nama = $nama;
    }

    final public function getNip() {
        return $this->nip;
    }

    public function setNip($nip) {
        $this->nip = $nip;
    }

    public function getNama() {
        return $this->nama;
    }

    public function setNama($nama) {
        $this->nama = $nama;
    }

    public function getJenis() {
        return "Umum";
    }

    public function hitungGaji() {
        return 0;
    }
}

class PegawaiTetap extends Pegawai {
    public function getJenis() {
        return "Tetap";
    }

    public function hitungGaji() {
        return 6000000;
    }
}
class PegawaiKontrak extends Pegawai {
    public function getJenis() {
        return "Kontrak";
    }

    public function hitungGaji() {
        return 4000000;
    }
}

final class LaporanPegawai {
    public function tampilkan($daftarPegawai) {
        echo "<table border='1' cellpadding='8' cellspacing='0'>";
        echo "<tr>
                <th>NIP</th>
                <th>Nama</th>
                <th>Jenis</th>
                <th>Gaji</th>
              </tr>";

        foreach ($daftarPegawai as $pegawai) {
            $gajiFormat = "Rp" . number_format($pegawai->hitungGaji(), 0, ',', '.');
            echo "<tr>
                    <td>{$pegawai->getNip()}</td>
                    <td>{$pegawai->getNama()}</td>
                    <td>{$pegawai->getJenis()}</td>
                    <td>{$gajiFormat}</td>
                  </tr>";
        }

        echo "</table>";
    }
}

$daftarPegawai = [
    new PegawaiTetap("P001", "Andi"),
    new PegawaiKontrak("P002", "Siti"),
    new PegawaiTetap("P003", "Budi")
];

$laporan = new LaporanPegawai();
$laporan->tampilkan($daftarPegawai);
?>