
<?php
class Nilai {
    private $matkul;
    private $nilai;

    public function __construct($matkul, $nilai) {
        $this->matkul = $matkul;
        $this->nilai = $nilai;
    }

    public function getMatkul() {
        return $this->matkul->nama;
    }

    public function getNilai() {
        return $this->nilai;
    }

    public function getBobot() {
        if ($this->nilai >= 85) return 4;
        elseif ($this->nilai >= 70) return 3;
        elseif ($this->nilai >= 60) return 2;
        elseif ($this->nilai >= 50) return 1;
        else return 0;
    }
}

