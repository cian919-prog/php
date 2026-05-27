<?php
//require_once 'Ticket.php';
class Voorstelling {
    public readonly Film $film;
    public readonly Zaal $zaal;
    public readonly string $datum;
    public readonly string $tijd;
    public readonly float $ticketPrijs;
    private array $tickets = [];

    
        public function __construct($film, $zaal, $datum, $tijd, $ticketPrijs) {
        $this->film = $film;
        $this->zaal = $zaal;
        $this->datum = $datum;
        $this->tijd = $tijd;
        $this->ticketPrijs = $ticketPrijs;
    }


    public function verkoopTicket(string $naam) : Ticket {
            $ticket = new Ticket($this, $naam, count($this->tickets) + 1); 

            $this->tickets[] = $ticket;

            if(count($this->tickets) > $this->zaal->aantalStoelen) {
                throw new Exception("Er zijn geen plaatsen meer beschikbaar.");
            }

            return $ticket;
    
    }
    public function getResterendePlaatsen() : int {
         return count($this->tickets) - $this->zaal->aantalStoelen;
        
    }
    public function isVol() : bool {
        if(count($this->tickets) === $this->zaal->aantalStoelen) {
            return true;
        } else {
            return false;
        }

    }
    public function getInkomsten() : float {
        return count($this->tickets) * $this->ticketPrijs;
  
    }

    public function getTicketAantal() : int {
        return count($this->tickets);
    }



    
  
}