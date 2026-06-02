<?php
// Class Beverage adalah contoh inheritance.
// Beverage mewarisi class Menu.

require_once __DIR__ . '/Menu.php';

class Beverage extends Menu {
    private string $iceLevel = 'Normal Ice'; // Encapsulation

    public function setIceLevel(string $iceLevel): void {
        $this->iceLevel = $iceLevel;
    }

    public function getIceLevel(): string {
        return $this->iceLevel;
    }
}
?>
