<?php
// MODEL: daily goals of one user (table: health_goals)

class Goal
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function defaults()
    {
        return [
            'calories' => 2000,
            'protein'  => 100,
            'carbs'    => 250,
            'fat'      => 70,
            'diets'    => 'Vegetarian,Low-Carb'
        ];
    }

    // Saved goals of this user, or the default ones
    public function get($username)
    {
        $stmt = $this->conn->prepare("SELECT * FROM health_goals WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        if ($row) {
            return $row;
        }
        return $this->defaults();
    }

    // Returns an error message, or null if the data is valid
    public function validate($calories, $protein, $carbs, $fat)
    {
        $values = [$calories, $protein, $carbs, $fat];

        foreach ($values as $value) {
            if (!is_numeric($value) || $value < 1 || $value > 100000) {
                return "Enter a number from 1 to 100000 in every goal.";
            }
        }
        return null;
    }

    public function save($username, $calories, $protein, $carbs, $fat, $diets)
    {
        // If this user already has a row, update it. Otherwise insert.
        $stmt = $this->conn->prepare(
            "INSERT INTO health_goals (username, calories, protein, carbs, fat, diets)
             VALUES (?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE calories = VALUES(calories), protein = VALUES(protein),
             carbs = VALUES(carbs), fat = VALUES(fat), diets = VALUES(diets)"
        );
        $stmt->bind_param("siiiis", $username, $calories, $protein, $carbs, $fat, $diets);
        $stmt->execute();
    }
}
