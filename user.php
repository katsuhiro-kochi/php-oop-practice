<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ユーザー管理プログラム</title>
</head>

<body>
    <h1>ユーザ管理プログラム</h1>
    <?php

    class User
    {
        public string $name;
        public int $age;

        public function __construct(string $name, int $age)
        {

            $this->name = $name;
            $this->age = $age;
        }

        public function introduction()
        {
            echo "<p>こんにちは、私は$this->name です。 $this->age  歳です。</p>";
        }
        public function judgement()
        {
            if ($this->age >= 20) {
                echo "<p>$this->name さんは成人です。</p>";
            } else {
                echo "<p>$this->name さんは未成年です。</p>";
            }
        }
    }

    $users = [
        ["name" => "田中太郎", "age" => 25],
        ["name" => "佐藤花子", "age" => 17],
        ["name" => "鈴木一郎", "age" => 30],

    ];

    echo "<h2>自己紹介</h2>";
    foreach ($users as $userDate) {
        $user = new User($userDate["name"], $userDate["age"]);


        $user->introduction();
    }

    echo "<h2>成人判定</h2>";
    foreach ($users as $userDate) {

        $user = new User($userDate["name"], $userDate["age"]);


        $user->judgement();


    }




    ?>
</body>

</html>