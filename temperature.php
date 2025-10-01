
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Celsius to Fahrenheit (Short HTML)</h1>
    <input id="c" placeholder="°C">
<button onclick="f.value=(c.value*9/5+32).toFixed(2)">Convert</button>
<input id="f" placeholder="°F" readonly>
<br>
<h1>Fahrenheit to Celsius (Short HTML)</h1>
<input id="f" placeholder="°F">
<button onclick="c.value=((f.value-32)*5/9).toFixed(2)">Convert</button>
<input id="c" placeholder="°C" readonly>
<br>
<h1>Eazy way bro X</h1>

<input id="t" placeholder="Temp">
<select id="u"><option>C</option><option>F</option></select>
<button onclick="r.innerText=u.value=='C'?(t.value*9/5+32).toFixed(2)+'°F':((t.value-32)*5/9).toFixed(2)+'°C'">Go</button>
<p id="r"></p>

    
</body>
</html>