<?php
class User
{
    // Properties
    public $name;
    public $surname;
    public $email;
    public $password;
    public $gender;
    public $birth_day;
    public $birth_month;
    public $birth_year;

    // Methods
    function create($name, $surname, $email, $password, $gender, $birth_day, $birth_month, $birth_year)
    {
        $this->name = $name;
        $this->surname = $surname;
        $this->email = $email;
        $this->password = $password;
        $this->gender = $gender;
        $this->birth_day = $birth_day;
        $this->birth_month = $birth_month;
        $this->birth_year = $birth_year;
    }
    function update($name, $surname, $email, $password, $gender, $birth_day, $birth_month, $birth_year)
    {
        if ($name !== null) {
            $this->name = $name;
        }
        if ($surname !== null) {
            $this->surname = $surname;
        }
        if ($email !== null) {
            $this->email = $email;
        }
        if ($password !== null) {
            $this->password = $password;
        }
        if ($gender !== null) {
            $this->gender = $gender;
        }
        if ($birth_day !== null) {
            $this->birth_day = $birth_day;
        }
        if ($birth_month !== null) {
            $this->birth_month = $birth_month;
        }
        if ($birth_year !== null) {
            $this->birth_year = $birth_year;
        }
    }
    function login($email, $password)
    {
        if ($this->email === $email && $this->password === $password) {
            return true;
        }
        return false;
    }
    function logout()
    {
        return true;
    }
    function delete()
    {
        return true;
    }

    function register($data)
    {
        $name = $data["firstName"];
        $surname = $data["lastName"];
        $email = $data["email"];
        $password = password_hash($data["password"], PASSWORD_DEFAULT);
        $gender = $data["gender"];
        $birth_day = $data["birth-day"];
        $birth_month = $data["birth-month"];
        $birth_year = $data["birth-year"];

        $db = mysqli_connect("localhost", "root", "root", "luxen_db");
        if (!$db) {
            die("Connection failed: " . mysqli_connect_error());
        }

        $query = "INSERT INTO `users`(`name`, `surname`, `email`, `password`, `gender`, `birth_day`, `birth_month`, `birth_year`) 
                VALUES ('$name','$surname','$email','$password', '$gender', '$birth_day', '$birth_month', '$birth_year')";
        $response = mysqli_query($db, $query);
        if (!$response) {
            die("Query failed: " . mysqli_error($db));
        }
        mysqli_close($db);
    }
}
?>