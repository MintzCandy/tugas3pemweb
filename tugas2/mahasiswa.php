<?php
class Mahasiswa {
    public $nama, $nim, $uts, $uas;

    public function __construct($nama, $nim, $uts, $uas) {
        $this->nama = $nama;
        $this->nim = $nim;
        $this->uts = $uts;
        $this->uas = $uas;
    }

    public function nilaiAkhir() {
        return ($this->uts * 0.4) + ($this->uas * 0.6);
    }

    public function grade() {
        $na = $this->nilaiAkhir();

        if ($na >= 85) return "A";
        elseif ($na >= 75) return "B";
        elseif ($na >= 65) return "C";
        elseif ($na >= 60) return "D";
        else return "E";
    }
}
?>