<?php

class Zaal {
    public readonly int $nummer;
    public readonly int $aantalStoelen;
    public readonly bool $isIMAX;

    public function __construct($nummer, $aantalStoelen, $isIMAX) {
    $this->nummer = $nummer;
    $this->aantalStoelen = $aantalStoelen;
    $this->isIMAX = $isIMAX;
    
  }

    


    public function getZaalnaam() : string {
        if ($this->isIMAX === true) {
            return "IMAX Zaal " . $this->nummer;
        } else {
            return "Zaal " . $this->nummer;
        }
    }


}


