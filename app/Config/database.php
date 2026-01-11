<?php

class Database {
    public static function connect() {
        return new mysqli("localhost", "root", "1", "stok_gudang");
    }
}
