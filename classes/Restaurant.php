<?php
class Restaurant { private string $name; private string $tagline; private string $address; private string $openHours; public function __construct(string $name,string $tagline,string $address,string $openHours){ $this->name=$name; $this->tagline=$tagline; $this->address=$address; $this->openHours=$openHours; } public function getName(): string { return $this->name; } public function getTagline(): string { return $this->tagline; } public function getAddress(): string { return $this->address; } public function getOpenHours(): string { return $this->openHours; } }
?>
