<?php
// MODEL: today's meals (table: health_meals)

class Meal
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function all()
    {
        $result = $this->conn->query("SELECT * FROM health_meals ORDER BY id");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
