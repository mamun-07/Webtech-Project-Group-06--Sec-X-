<?php
// MODEL: recommended recipes (table: health_recipes)

class Recipe
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function get($diet)
    {
        if ($diet === 'All') {
            $result = $this->conn->query("SELECT * FROM health_recipes");
            return $result->fetch_all(MYSQLI_ASSOC);
        }

        $stmt = $this->conn->prepare("SELECT * FROM health_recipes WHERE diet = ?");
        $stmt->bind_param("s", $diet);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
