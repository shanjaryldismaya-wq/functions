<?php
declare(strict_types=1);
include 'header.php';

// MULTIDIMENSIONAL ARRAY (Required)
$products = [
    "Mechanical Keyboard" => ["price" => 2850, "stock" => 7],
    "Wireless Mouse"      => ["price" => 1250, "stock" => 22],
    "Gaming Headset"      => ["price" => 3499, "stock" => 5],
    "USB-C Charger"       => ["price" => 899,  "stock" => 14],
    "Mouse Pad"           => ["price" => 399,  "stock" => 30]
];

// GLOBAL TAX RATE
$tax_rate = 12;

// CONDITIONAL FUNCTION
function get_reorder_message(int $stock): string {
    return $stock < 10 ? "Yes" : "No";  // ternary operator
}

function get_total_value(float $price, int $stock): float {
    return $price * $stock;
}

function get_tax_due(float $price, int $stock, int $rate): float {
    $total = $price * $stock;
    return $total * ($rate / 100);
}
?>

<style>
table {
    width: 80%;
    margin: 40px auto;
    border-collapse: collapse;
    background: white;
    color: black;
}
th {
    background: #1d3557;
    color: white;
    padding: 12px;
}
td {
    padding: 10px;
    border-bottom: 1px solid #ccc;
    text-align: center;
}
.yes { color: red; font-weight: bold; }
.no { color: green; font-weight: bold; }
</style>

<h2 style="text-align:center; margin-top:30px;">STOCK CONTROL TABLE</h2>

<table>
<tr>
    <th>Product</th>
    <th>Stock</th>
    <th>Re-order</th>
    <th>Total Value</th>
    <th>Tax Due</th>
</tr>

<?php foreach ($products as $name => $info): ?>
    <?php
        $price = $info["price"];
        $stock = $info["stock"];
        $reorder = get_reorder_message($stock);

        $totalValue = get_total_value($price, $stock);
        $taxDue     = get_tax_due($price, $stock, $tax_rate);

        // EXTRA CONDITIONAL (for assignment complexity)
        if ($stock == 0) {
            $status = "<td colspan='5' style='color:red;'>OUT OF STOCK</td>";
        }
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

<?php include 'footer.php'; ?>
