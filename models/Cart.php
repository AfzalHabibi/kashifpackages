<?php

require_once 'Item.php';

class Cart {

    private $items;

    public function __construct() {
        $this->items = array();
    }

//    public function __set($name, $value) {
//        $method = "set$name";
//        if (!method_exists($this, $method)) {
//            throw new Exception("SET Property $name does not exist");
//        }
//        $this->$method($value);
//    }

    public function __get($name) {
        $method = "get$name";
        if (!method_exists($this, $method)) {
            throw new Exception("GET Property $name does not exist");
        }
        return $this->$method();
    }

    private function getItems() {
        if ($this->count) {
            return $this->items;
        }
        return FALSE;
    }

    private function getCount() {
        $total = 0;

        foreach ($this->items as $item) {
            $total += $item->quantity;
        }
        return $total;
    }

    private function getTotal() {
        $total = 0;

        foreach ($this->items as $item) {
            $total += $item->total;
        }
        return $total;
    }

    public function addToCart($item) {

        if (!$item instanceof Item) {
            throw new Exception("Not a valid Item Object");
        }

        if (array_key_exists($item->itemID, $this->items)) {

            $this->items[$item->itemID]->quantity += $item->quantity;
        } else {
            $this->items[$item->itemID] = $item;
        }
    }

    public function removeItem($item) {

        if (!$item instanceof Item) {
            throw new Exception("Not a valid Item Object");
        }

        if (array_key_exists($item->itemID, $this->items)) {

            unset($this->items[$item->itemID]);
        }
    }

    public function updateCart($qtys) {
        if (!is_array($qtys)) {
            throw new Exception("Invalid Quantity Format");
        }

        foreach ($this->items as $item) {
            if (is_numeric($qtys[$item->itemID])) {
                if ($qtys[$item->itemID] > 0) {
                    $item->quantity = $qtys[$item->itemID];
                }
                else if ($qtys[$item->itemID] == 0) {
                    $this->removeItem($item);
                }
            }
        }
    }

    public function emptyCart() {
        $this->items = array();
    }

}
