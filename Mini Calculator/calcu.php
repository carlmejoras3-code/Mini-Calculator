<?php
$message = "";
$isError = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num1 = (float)$_POST["num1"];
    $num2 = (float)$_POST["num2"];
    $operation = $_POST["operation"];
    $business = $_POST["business"];

    $error = false;
    $result = 0.0;

    if ($operation == "add") {
        $result = $num1 + $num2;
    } elseif ($operation == "subtract") {
        $result = $num1 - $num2;
    } elseif ($operation == "multiply") {
        $result = $num1 * $num2;
    } else {
        if ($num2 == 0) {
            $error = true;
                $isError = true;
            $message = "Dili pwede ma-divide sa zero.";
        } else {
            $result = $num1 / $num2;
        }
    }

    if (!$error) {
        $total = "₱" . number_format($result, 2);

        if ($business == "palengke") {
            $message = "Ang total para sa imong palit: " . $total;
        } elseif ($business == "canteen") {
            $message = "Total para sa imong order: " . $total;
        } else {
            if ($operation == "subtract") {
                $message = "Ang sukli gikan sa ₱" . number_format($num1, 2) . ": " . $total;
            } else {
                $message = "Ang total sa imong gipalit: " . $total;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kalkulador sa Tubigon</title>
    <style>
        :root {
            --ink: #18354a;
            --teal: #087d73;
            --coral: #ff8a65;
            --cream: #fffaf0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            overflow-x: hidden;
            font-family: "Trebuchet MS", "Segoe UI", sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 12% 18%, rgba(255, 202, 134, .75) 0 70px, transparent 71px),
                radial-gradient(circle at 88% 82%, rgba(71, 193, 184, .45) 0 110px, transparent 111px),
                linear-gradient(135deg, #e9f7f4 0%, #fff2d8 100%);
            padding: 32px 18px;
        }

        .box {
            position: relative;
            width: min(440px, 100%);
            padding: 28px;
            background: rgba(255, 255, 255, .92);
            border: 1px solid rgba(255, 255, 255, .85);
            border-radius: 28px;
            box-shadow: 0 24px 60px rgba(34, 91, 94, .18), 0 4px 0 #b8ded8;
            backdrop-filter: blur(10px);
        }

        .box::before {
            content: "";
            position: absolute;
            width: 82px;
            height: 82px;
            right: -18px;
            top: -22px;
            border: 16px solid rgba(255, 138, 101, .16);
            border-radius: 50%;
            pointer-events: none;
        }

        h2 {
            position: relative;
            margin: 0 0 22px;
            padding-bottom: 14px;
            text-align: center;
            font-size: 28px;
            letter-spacing: -.5px;
        }

        h2::after {
            content: "";
            position: absolute;
            left: 50%;
            bottom: 0;
            width: 58px;
            height: 5px;
            transform: translateX(-50%);
            background: var(--coral);
            border-radius: 999px;
        }

        label {
            display: block;
            margin: 12px 0 6px;
            font-size: 14px;
            font-weight: 800;
        }

        input[type=number],
        select {
            width: 100%;
            height: 48px;
            padding: 10px 14px;
            margin-bottom: 4px;
            border: 2px solid #d9e9e6;
            border-radius: 14px;
            outline: none;
            background: #fafffe;
            color: var(--ink);
            font: 700 18px "Trebuchet MS", sans-serif;
            transition: border-color .2s, box-shadow .2s, transform .2s;
        }

        input[type=number]:focus,
        select:focus {
            border-color: #53b9af;
            box-shadow: 0 0 0 4px rgba(83, 185, 175, .13);
            transform: translateY(-1px);
        }

        .business-group {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin: 8px 0 18px;
        }

        .business-group label {
            display: flex;
            min-height: 74px;
            margin: 0;
            align-items: center;
            justify-content: center;
            text-align: center;
            cursor: pointer;
            border: 2px solid #d9e9e6;
            border-radius: 14px;
            background: #fbfdfc;
            transition: .2s ease;
        }

        .business-group input {
            position: absolute;
            opacity: 0;
        }

        .business-group label:has(input:checked) {
            border-color: var(--teal);
            background: #dff3ef;
            color: #087168;
            box-shadow: 0 6px 14px rgba(8, 125, 115, .12);
            transform: translateY(-2px);
        }

        button {
            width: 100%;
            height: 54px;
            border: none;
            border-radius: 16px;
            background: linear-gradient(135deg, #087d73, #0a9c8c);
            color: white;
            font: 800 19px "Trebuchet MS", sans-serif;
            letter-spacing: .2px;
            box-shadow: 0 10px 20px rgba(8, 125, 115, .22);
            cursor: pointer;
            transition: transform .15s, box-shadow .15s;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 24px rgba(8, 125, 115, .28);
        }

        button:active {
            transform: translateY(1px);
        }

        .result {
            margin-top: 18px;
            padding: 16px;
            border-left: 6px solid #f7b84b;
            border-radius: 14px;
            background: #fff4cd;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            animation: result-in .35s ease-out;
        }

        .result.error {
            border-left-color: #e66b64;
            background: #ffe7e3;
            color: #a83e38;
        }

        @keyframes result-in {
            from {
                opacity: 0;
                transform: translateY(8px) scale(.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @media (max-width: 420px) {
            body {
                padding: 16px 10px;
            }

            .box {
                padding: 22px 16px;
                border-radius: 22px;
            }

            .business-group {
                grid-template-columns: 1fr;
            }

            .business-group label {
                min-height: 48px;
            }
        }
    </style>
</head>

<body>
    <div class="box">
        <h2>Kalkulador sa Tubigon</h2>

        <form method="post">
            <label>Unang numero</label>
            <input type="number" name="num1" step="any" required value="<?php echo isset($_POST["num1"]) ? htmlspecialchars($_POST["num1"]) : ""; ?>">

            <label>Ikaduhang numero</label>
            <input type="number" name="num2" step="any" required value="<?php echo isset($_POST["num2"]) ? htmlspecialchars($_POST["num2"]) : ""; ?>">

            <label>Operasyon</label>
            <select name="operation">
                <option value="add" <?php echo (!isset($_POST["operation"]) || $_POST["operation"] == "add") ? "selected" : ""; ?>>Add (+)</option>
                <option value="subtract" <?php echo (isset($_POST["operation"]) && $_POST["operation"] == "subtract") ? "selected" : ""; ?>>Subtract (-)</option>
                <option value="multiply" <?php echo (isset($_POST["operation"]) && $_POST["operation"] == "multiply") ? "selected" : ""; ?>>Multiply (×)</option>
                <option value="divide" <?php echo (isset($_POST["operation"]) && $_POST["operation"] == "divide") ? "selected" : ""; ?>>Divide (÷)</option>
            </select>

            <label>Klase sa negosyo</label>
            <div class="business-group">
                <label><input type="radio" name="business" value="palengke" <?php echo (!isset($_POST["business"]) || $_POST["business"] == "palengke") ? "checked" : ""; ?>>Palengke</label>
                <label><input type="radio" name="business" value="canteen" <?php echo (isset($_POST["business"]) && $_POST["business"] == "canteen") ? "checked" : ""; ?>>Canteen</label>
                <label><input type="radio" name="business" value="sari" <?php echo (isset($_POST["business"]) && $_POST["business"] == "sari") ? "checked" : ""; ?>>Sari-sari Store</label>
            </div>

            <button type="submit">Kwentahon</button>
        </form>

        <?php if ($message != "") { ?>
            <div class="result<?php echo $isError ? " error" : ""; ?>"><?php echo htmlspecialchars($message); ?></div>
        <?php } ?>
    </div>
</body>

</html>