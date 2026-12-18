
<?php

require_once __DIR__ . '/BangunDatar.php';

class Lingkaran extends BangunDatar
{
    public function __construct(private float $jariJari)
    {
    }

    public function luas(): float
    {
        return M_PI * ($this->jariJari ** 2);
    }

    public function keliling(): float
    {
        return 2 * M_PI * $this->jariJari;
    }

    public function nama(): string
    {
        return "Lingkaran";
    }
}
