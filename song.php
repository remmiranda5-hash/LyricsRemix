<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Lyric Remix</title>
    <style>
        body {
            font-family: Arial;
            background-color: rgb(223, 175, 230);
            padding: 20px;
        }
        h1, h2 {
            color: black;
        }
        .verse, .chorus {
            margin-bottom: 20px;
            padding: 10px;
            background-color: rgb(255, 255, 255);
            border-left: 5px solid #0077cc;
        }
    </style>
</head>
<body>

<?php
// nasic song info
$title = "Magbago Ka";
$artist = "Freddie Aguilar";
$mood = "reflective";

// numeric variables
$verseCount = 3;
$repeatChorus = 2;

// arrays of nouns and verbs
$nouns = ["kinabukasan", "kalokohan", "kabutihan", "pangarap", "ama", "ina", "kulungan"];
$verbs = ["nag-isip", "nagsikap", "pinabayaan", "nagkulang", "ibinigay", "bumagsak", "nagpabaya", "naglalasing", "pinapansin", "magbago", "umabot", "naaawa", "bibiguin", "magsisi"];

// song structure
$verse1 = [
    "'Di ka man lang " . $verbs[0],
    "'Di ka man lang " . $verbs[1],
    $verbs[2] . " mo ang iyong " . $nouns[0],
    "Ba't ka ganyan?"
];

$verse2 = [
    "'Di naman sila " . $verbs[3],
    $verbs[4] . " ang 'yong kailangan",
    "Bakit " . $verbs[5] . " ka sa " . $nouns[1] . "?",
    $verbs[6] . " ka"
];

$verse3 = [
    "Lagi kang " . $verbs[7],
    $nouns[4] . " mo'y 'di " . $verbs[8],
    "Nais lang naman nila'y sa 'yong " . $nouns[2],
    $verbs[9] . " ka"
];

$chorus = [
    $verbs[9] . " ka, " . $verbs[9] . " ka",
    "Kung lalagi kang ganyan",
    "Ikaw ay walang pupuntahan",
    "Baka " . $verbs[10] . " ka hanggang sa " . $nouns[6],
    "Mag-isip ka"
];

// type juggling example
$totalLines = $verseCount + $repeatChorus; 
$summary = "Total sections: " . $totalLines; 

// display song
echo "<h1>$title</h1>";
echo "<h2>by $artist</h2>";
echo "<p><strong>Mood:</strong> $mood</p>";
echo "<p><em>$summary</em></p>";

echo "<div class='verse'><h3>Verse 1</h3>";
foreach ($verse1 as $line) {
    echo "<p>$line</p>";
}
echo "</div>";

echo "<div class='verse'><h3>Verse 2</h3>";
foreach ($verse2 as $line) {
    echo "<p>$line</p>";
}
echo "</div>";

echo "<div class='verse'><h3>Verse 3</h3>";
foreach ($verse3 as $line) {
    echo "<p>$line</p>";
}
echo "</div>";

// repeat chorus
for ($i = 1; $i <= $repeatChorus; $i++) {
    echo "<div class='chorus'><h3>Chorus (x$i)</h3>";
    foreach ($chorus as $line) {
        echo "<p>$line</p>";
    }
    echo "</div>";
}
?>

</body>
</html>