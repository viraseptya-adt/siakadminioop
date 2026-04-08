
<?php
require_once 'User.php';

class Mahasiswa extends User {
    private $nim;
    private $nilai = [];

    public function __construct($nama, $nim) {
        parent::__construct($nama);
        $this->nim = $nim;
    }

    public function tambahNilai($matkul, $nilai) {
        $this->nilai[] = new Nilai($matkul, $nilai);
    }

    public function getNilai() {
        return $this->nilai;
    }

    public function hitungIPK() {
        $total = 0;
        foreach ($this->nilai as $n) {
            $total += $n->getBobot();
        }
        return count($this->nilai) > 0 ? $total / count($this->nilai) : 0;
    }
}
