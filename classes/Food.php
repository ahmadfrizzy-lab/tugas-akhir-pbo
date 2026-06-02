<?php
// Class Food adalah contoh inheritance.
// Food mewarisi class Menu.

require_once __DIR__ . '/Menu.php';

class Food extends Menu {
    private string $spiceLevel = 'Medium'; // Encapsulation

    public function setSpiceLevel(string $spiceLevel): void {
        $this->spiceLevel = $spiceLevel;
    }

    public function getSpiceLevel(): string {
        return $this->spiceLevel;
    }
}
?>
