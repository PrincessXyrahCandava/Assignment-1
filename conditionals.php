<?php
// PHP Conditional Statements - Ice Cream Edition 🍦

// ------------------------------------------------------------------
// 1. IF Statement
// Checks if today is hot enough for ice cream.
// ------------------------------------------------------------------
echo "1. IF STATEMENT<br>";
$temperature = 32; // In Celsius

if ($temperature >= 30) {
    echo "It's super hot today! Time for an ice cream break.<br>";
}
echo "<br>";

// ------------------------------------------------------------------
// 2. IF...ELSE Statement
// Checks if you have enough ice cream scoops left.
// ------------------------------------------------------------------
echo "2. IF...ELSE STATEMENT<br>";
$iceCreamScoopsLeft = 3;

if ($iceCreamScoopsLeft > 0) {
    echo "Enjoy your delicious scoop of ice cream!<br>";
} else {
    echo "Oh no! No ice cream left. Time to restock the freezer.<br>";
}
echo "<br>";

// ------------------------------------------------------------------
// 3. IF...ELSEIF...ELSE Statement
// Determines your ice cream habit level based on days eaten per week.
// ------------------------------------------------------------------
echo "3. IF...ELSEIF...ELSE STATEMENT<br>";
$iceCreamDaysCount = 5; // Days eaten ice cream this week

if ($iceCreamDaysCount >= 7) {
    echo "Ice Cream Habit: Ultimate Fanatic! (7 days a week)<br>";
} elseif ($iceCreamDaysCount >= 4) {
    echo "Ice Cream Habit: Regular Treat Enthusiast! (4-6 days a week)<br>";
} elseif ($iceCreamDaysCount >= 1) {
    echo "Ice Cream Habit: Moderate Enjoyer! (1-3 days a week)<br>";
} else {
    echo "Ice Cream Habit: No ice cream this week? Unbelievable!<br>";
}
echo "<br>";

// ------------------------------------------------------------------
// 4. SWITCH Statement
// Selects the ice cream flavor based on the day of the week.
// ------------------------------------------------------------------
echo "4. SWITCH STATEMENT<br>";
$dayOfWeek = "Friday";

switch ($dayOfWeek) {
    case "Monday":
        echo "Today is Monday: Mint Chocolate Chip to kickstart the week!<br>";
        break;
    case "Wednesday":
        echo "Today is Wednesday: Wild Strawberry for a hump-day boost!<br>";
        break;
    case "Friday":
        echo "Today is Friday: Double Fudge Sundae to celebrate the weekend!<br>";
        break;
    case "Sunday":
        echo "Today is Sunday: Classic Vanilla Cone to wrap up the week.<br>";
        break;
    default:
        echo "Today is $dayOfWeek: Dealer's choice—pick your favorite scoop!<br>";
        break;
}
?>