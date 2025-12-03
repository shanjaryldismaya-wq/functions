<?php
declare(strict_types=1);

// Products array
$products = [
    "Mechanical Keyboard" => ["price" => 2850, "stock" => 7],
    "Wireless Mouse"      => ["price" => 1250, "stock" => 22],
    "Gaming Headset"      => ["price" => 3499, "stock" => 5],
    "USB-C Charger"       => ["price" => 899,  "stock" => 14],
    "Mouse Pad"           => ["price" => 399,  "stock" => 30]
];

// Global tax rate
$tax_rate = 12;

// Re-order?
function get_reorder_message(int $stock): string {
    return ($stock < 10) ? "Yes" : "No";
}

// Total value
function get_total_value(float $price, int $qty): float {
    return $price * $qty;
}

// Tax due
function get_tax_due(float $price, int $qty, int $tax): float {
    $total = $price * $qty;
    return $total * ($tax / 100);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Stock Control</title>
    <style>
        body {
            font-family: Arial;
            background: #f5f7fa;
            padding: 40px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            letter-spacing: 1px;
        }

        table {
            width: 70%;
            margin: auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.10);
        }

        th {
            background: #1d3557;
            color: white;
            padding: 12px;
            letter-spacing: 1px;
            font-size: 14px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        tr:hover {
            background: #eef2f7;
        }

        .yes {
            color: #e63946;
            font-weight: bold;
        }

        .no {
            color: #2a9d8f;
            font-weight: bold;
        }
    </style>
</head>
<body>

<h2>STOCK CONTROL</h2>

<table>
    <tr>
        <th>PRODUCT</th>
        <th>STOCK</th>
        <th>RE-ORDER</th>
        <th>TOTAL VALUE</th>
        <th>TAX DUE</th>
    </tr>

    <?php foreach ($products as $name => $data): ?>
        <?php
            $price = $data["price"];
            $stock = $data["stock"];
            $reorder = get_reorder_message($stock);
            $totalValue = get_total_value($price, $stock);
            $taxDue = get_tax_due($price, $stock, $tax_rate);
        ?>

        <tr>
            <td><?= $name ?></td>
            <td><?= $stock ?></td>
            <td class="<?= strtolower($reorder) ?>"><?= $reorder ?></td>
            <td>₱<?= number_format($totalValue, 2) ?></td>
            <td>₱<?= number_format($taxDue, 2) ?></td>
        </tr>

    <?php endforeach; ?>
</table>

</body>
</html>
