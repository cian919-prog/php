<?php

class Film
{
    public readonly string $title;
    public readonly string $regisseur;
    public readonly int $duurInMinuten;
    public readonly int $leeftijdsgrens;

    public function __construct($title, $regisseur, $duurInMinuten, $leeftijdsgrens)
    {
        $this->title = $title;
        $this->regisseur = $regisseur;
        $this->duurInMinuten = $duurInMinuten;
        $this->leeftijdsgrens = $leeftijdsgrens;
    }

    public function getDuurAlsString(): string
    {
        $uren = floor($this->duurInMinuten / 60);
        $minuten = $this->duurInMinuten % 60;
        return $uren . " uur en " . $minuten . " minuten";
    }
    public function isGeschiktVoor(int $leeftijd): bool
    {
        if ($leeftijd >= $this->leeftijdsgrens) {
            return true;
        } else {
            return false;
        }
    }
    public function getSamenvatting(): string
    {
        return "De film " . $this->title . " is geregisseerd door " . $this->regisseur . " en duurt " . $this->getDuurAlsString() . ". De leeftijdsgrens is " . $this->leeftijdsgrens . " jaar.";
    }
}
