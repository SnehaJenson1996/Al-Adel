<?php
$this->load->helper('menu_helper.php');

// Company details
$company = $comapny_records[0] ?? null;

// Quotation details
$record = $records1[0] ?? null;
$amc_discount = $record->amc_discount ?? 0;
$quotation_date = !empty($record->revision_date) 
    ? date('d-M-Y', strtotime($record->revision_date)) 
    : date('d-M-Y', strtotime($record->quotation_date));
?>

<html>
<head>
    <title>AMC Quotation</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 13px; margin:0 25px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #BFC9CA; }
        .text-right { text-align: right; }
        .no-border { border: none; }
        .footer {
      text-align: center;
      font-size: 12px;
      /* position: fixed;
      bottom: 5px; */
      left: 0;
      right: 0;
      width: 100%;
    }

    .footer img {
      max-width: 100%;
      height: auto;
      display: block;
      margin: 0 auto;
    }

    
 @page {
    margin: 140px 20px 110px 20px;
}
 .header-img {
    margin-top: -2mm;
}
        /* @media print {
            body { margin: 0; }
            footer { position: fixed; bottom: 0; width: 100%; }
        } */
    </style>
</head>
<body>

    <!-- Header -->
   
        <div style="position: fixed; top: -120px; left: 0; right: 0; height: 120px;">

     <table style="width:100%; border-collapse:collapse; border:0;">
        <tr>
            <td style="width:60%; padding:0 10px;">
                    <img src="<?= $headerPath ?>" style="max-height:120px;">
            </td>
          
        </tr>
    </table>
    </div>
    

    <!-- Quotation Info -->
    <h2 align="center">ANNUAL MAINTENANCE PROPOSAL</h2>

    <table class="no-border">
        <tr><td>Date: <?php echo $quotation_date; ?></td></tr>
        <tr><td>Quote Ref: <?php echo $record->quotation_code ?? ''; ?></td></tr>
    </table>

    <!-- Customer Info -->
    <h3>To:</h3>
    <p>
        <b><?php echo $record->customer_name ?? ''; ?></b><br>
        <?php echo $record->billing_state ?? ''; ?><br>
        <?php echo $record->billing_country ?? ''; ?><br>
        Attention: <?php echo $record->cp_name ?? ''; ?><br>
        Mobile: <?php echo $record->cp_mobile ?? ''; ?>
    </p>

    <!-- Table of Items -->
    <h4>Offered Prices</h4>
    <table>
        <thead>
            <tr>
                <th>SN</th>
                <th>Particulars</th>
                <th>Quantity</th>
                <th>Price (AED)</th>
                <th>Total (AED)</th>
            </tr>
        </thead>
        <tbody>
        <?php 
        $grand_total_calc = 0;
        foreach ($records2 as $i => $item): 
            $total = ($item->total - ($item->dis_val ?? 0));
            $grand_total_calc += $total;
        ?>
            <tr>
                <td><?php echo $i + 1; ?></td>
                <td><?php echo $item->product_id; ?></td>
                <td><?php echo $item->quantity; ?></td>
                <td><?php echo $item->price; ?></td>
                <td class="text-right"><?php echo number_format($total, 2); ?></td>
            </tr>
        <?php endforeach; ?>

        <?php if($amc_discount > 0): ?>
            <tr>
                <td colspan="4" class="text-right"><b>AMC Discount</b></td>
                <td class="text-right"><?php echo number_format($amc_discount, 2); ?></td>
            </tr>
        <?php endif; ?>

        <tr>
    <td colspan="4" class="text-right"><b>Discount (%)</b></td>
    <td class="text-right">
        <?= number_format($record->discount_percent ?? 0, 2) ?>
    </td>
</tr>

<tr>
    <td colspan="4" class="text-right"><b>Discount Amount</b></td>
    <td class="text-right">
        <?= number_format($record->discount ?? 0, 2) ?>
    </td>
</tr>
           <tr>
    <td colspan="4" class="text-right"><b>VAT</b></td>
    <td class="text-right"><?= number_format($record->vat_amt ?? 0, 2) ?></td>
</tr>

<tr>
    <td colspan="4" class="text-right"><b>Grand Total</b></td>
    <td class="text-right"><b><?= number_format($record->grand_total ?? 0, 2) ?></b></td>
</tr>
        </tbody>
    </table>

    <!-- Scope of Work -->
    <h4>Scope of Work</h4>
    <p><?php echo nl2br($record->scope_work ?? ''); ?></p>

    <!-- Terms -->
    <h4>Payment Terms</h4>
    <p><?php echo nl2br($record->payment_term ?? ''); ?></p>

    <h4>Exclusion Terms</h4>
    <p><?php echo nl2br($record->exclusion_terms ?? ''); ?></p>

    <h4>PPM & Reactive Calls</h4>
    <p><?php echo nl2br($record->ppm_details ?? ''); ?></p>

    <!-- Footer -->
 <div style="position: fixed; bottom: 0; left: 0; right: 0;">
            <img src="<?= $footerPath ?>" style="width:100%;">
</div>

    <script>
document.addEventListener("DOMContentLoaded", function () {
    setTimeout(function () {
        window.focus();
        window.print();
    }, 1200);
});
</script>

</body>
</html>
