
<?php

abstract class BangunDatar
{
    abstract public function luas(): float;

    abstract public function keliling(): float;

    abstract public function nama(): string;

    public function deskripsi(): string
    {
        return sprintf(
            "%s | Luas: %.2f | Keliling: %.2f",
            $this->nama(),
            $this->luas(),
            $this->keliling()
        );
    }
}
