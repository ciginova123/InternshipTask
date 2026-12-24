<?php
class Product {
    private $id;
    private $name;
    private $price;
    private $quantity;
    public function __construct($id, $name, $price, $quantity) {
        $this->id = $id;
        $this->name = $name;
        $this->price = $price;
        $this->quantity = $quantity;
    }
    public function displayProduct() {
        echo "Product ID: " . $this->id . "<br>";
        echo "Product Name: " . $this->name . "<br>";
        echo "Product Price: " . $this->price . "<br>";
        echo "Quantity: " . $this->quantity . "<br>";
    }
    public function calculateTotalValue() {
        echo "Total Value: ".$this->price * $this->quantity;
    }
}
$product = new Product(101, "Laptop", 50000, 5);
$product->displayProduct();
echo "<br>";
$product->calculateTotalValue();

?>