<?php

class Ticket {
    

    public readonly Voorstelling $voorstelling;
    public readonly string $naam;
    public readonly int $ticketnummer;

    public function __construct($voorstelling, $naam, $ticketnummer) {
    $this->voorstelling = $voorstelling;
    $this->naam = $naam;
    $this->ticketnummer = $ticketnummer;
  }

    public function getPrijs() : float {
        return $this->voorstelling->ticketPrijs;
        
    }
    public function getBevestiging() :string {
        return 'ticket #' . $this->ticketnummer . ' voor ' . $this->voorstelling->film->title . ' op ' . $this->voorstelling->datum . ' om ' . $this->voorstelling->tijd . ' is gekocht door ' . $this->naam . ' voor €' . number_format($this->getPrijs(), 2);
       
    }

  
}
