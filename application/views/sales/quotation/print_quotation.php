<!DOCTYPE html>
<html>

<head>
    <title>Quotation</title>
   <style>
        /* ================= PAGE SETUP ================= */
      @page {
    size: A4;
    margin: 20mm 12mm 0px 12mm; /* top 20mm, sides 12mm, bottom 60px */
}

       body {
    font-family: "Franklin Gothic Book", Arial, sans-serif;
    font-size: 13px;
    margin: 0;
    padding-bottom: 60px; /* leave space for footer */
    color: #333;
}


        /* ================= COVER PAGE ================= */
        .cover-page {
            page-break-after: always;
            margin: -12mm; /* override page margin ONLY for cover */
        }

        .cover-page img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* ================= COMMON ================= */
        table {
            width: 100%;
            max-width: 100%;
            border-collapse: collapse;
            box-sizing: border-box;
        }

        /* ================= PARTY TABLE ================= */
        .party-table {
            margin-bottom: 15px;
        }

        .party-table td {
            vertical-align: top;
            padding: 10px;
        }

        .section-title {
            background-color: #2C2C2C;
            color: #C49A00;
            padding: 6px;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            font-size: 13px;
        }

        .info {
            font-size: 12px;
            line-height: 1.5;
            text-transform: uppercase;
        }

        /* ================= PRODUCTS TABLE ================= */
        table.products {
            font-size: 12px;
            margin-bottom: 20px;
            table-layout: fixed;
        }

        table.products th {
            background-color: #2C2C2C;
            color: #C49A00;
            padding: 8px;
            border: 1px solid #555;
            text-align: center;
        }

        table.products td {
            border: 1px solid #aaa;
            padding: 7px;
            text-align: center;
            word-wrap: break-word;
        }

        table.products td:nth-child(3) {
            text-align: left;
            font-weight: bold;
        }

        table.products tr:nth-child(even) td {
            background-color: #f9f9f9;
        }

        .product-description {
            font-size: 11px;
            font-weight: normal;
            color: #555;
            margin-top: 4px;
            display: block;
            line-height: 1.4;
        }

        /* ================= MAIN CONTENT ================= */
        .main-content {
            padding: 10px;
           border: none;
            box-sizing: border-box;
        }

        /* ================= TOTALS ================= */
        table.totals {
            width: 40%;
            float: right;
            font-size: 12px;
        }

        table.totals td {
            border: 1px solid #aaa;
            padding: 6px;
            text-align: right;
        }

        table.totals td.label {
            font-weight: bold;
            background-color: #f2f2f2;
        }

        table.totals td.total {
            background-color: #2C2C2C;
            color: #C49A00;
            font-weight: bold;
            font-size: 13px;
        }

        /* ================= TERMS ================= */
        /* .terms-title {
            background-color: #2C2C2C;
            color: #C49A00;
            padding: 6px;
            font-weight: bold;
            font-size: 13px;
            margin-top: 15px;
            text-transform: uppercase;
        } */

            .terms-section {
    page-break-inside: avoid;
    break-inside: avoid;
    margin-top: 15px;
}

.terms-title {
    page-break-after: avoid;
    break-after: avoid;
     background-color: #2C2C2C;
            color: #C49A00;
            padding: 6px;
            font-weight: bold;
            font-size: 13px;
            margin-top: 15px;
            text-transform: uppercase;
}

.terms-table {
    page-break-inside: avoid;
    break-inside: avoid;
}

        /* .terms-table td {
            padding: 6px;
            border: 1px solid #ddd;
        } */

        .terms-table td {
        font-size: 11px;
        line-height: 1.3;
        border: 1px solid #ddd;
         padding: 6px;
    }
        .terms-table td:first-child {
            width: 25%;
            font-weight: bold;
            background-color: #f9f9f9;
        }

        /* ================= FOOTER ================= */
        /* .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 12px;
        } */
    .footer {
            text-align: center;
            font-size: 12px;
            position: fixed;
            bottom: 0;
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
        /* .footer img {
            max-width: 100%;
            display: block;
            margin: 0 auto;
        } */

            /* .footer img {
    max-width: 100%;
    height: 60px;   /* 👈 control height */
    /* object-fit: contain;
    display: block;
    margin: 0 auto;
} */ */

 .products {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
    break-inside: auto;
    page-break-inside: auto;
}

.products thead {
    display: table-header-group;
}

.products tbody {
    display: table-row-group;
}

.products tr {
    page-break-inside: avoid !important;
    break-inside: avoid;
}

.products th,
.products td {
    border: 1px solid #000;
    padding: 6px;
    font-size: 12px;
    vertical-align: top;
    word-wrap: break-word;
}


@media print {
    .footer {
        page-break-after: always;
    }
}
    </style>
</head>

<body>
    <!-- COVER PAGE -->
    <div class="cover-page">
       <img src="http://134.195.196.235/c3pprojects/aladel_erp/public/quotation_cover/Quotation_cover_page1.jpg">
    </div>

    <!-- Header Logo -->
    <!-- <table style="width:100%; border-collapse:collapse;">
        <tr>
            <td style="width:100%; vertical-align:middle;">
                <img src="<?= $headerPath ?>" alt="Company Logo" style="width:100%; ">
            </td>
        </tr>
    </table> -->

    <!-- Quotation Title & Details -->
    <table style="width:100%; border-collapse:collapse; margin-bottom:15px;">
        <tr>
            <td style="width:100%; text-align:right; vertical-align:middle; padding:10px;">
                <div style="font-size:20px; font-weight:bold; color:#2C2C2C;">Sales Quotation</div>
                <div style="font-size:12px;"><?= $quotation_details['quotation_code'] ?></div>
                <div style="font-size:12px;"><?= date('d-m-Y', strtotime($quotation_details['quotation_date'])) ?></div>
            </td>
        </tr>
    </table>

    <!-- Supplier / Buyer -->
    <!-- <table class="party-table" style="width:100%; border-collapse:collapse;">
        <tr> -->
            <!-- COMPANY DETAILS-->
        <!-- <td width="33%" style="border:1px solid #000; padding:10px;">
            <div class="section-title">Company</div>
            <div class="info">
                <strong>AL ADEL AUTOMATIC DOORS TR LLC</strong><br>
                Al Aref Building, Office No. 14,<br>
                Industrial Area 18,<br>
                Sharjah, United Arab Emirates<br>
                +97165442460, +971502789725
            </div>
        </td>
            <td width="50%" style="border:1px solid #000; padding:10px;">
                <div class="section-title">Supplier</div>
                <div class="info">
                    <?= $branch_name ?><br>
                    <?= $branch_contact ?><br>
                    <?= $branch_address ?><br>
                    <?= $branch_location ?>
                </div>
            </td>

            <td width="50%" style="border:1px solid #000; padding:10px;">
                <div class="section-title">Buyer</div>
                <div class="info">
                    <?= $customer_name ?><br>
                    <?= $contact_number ?><br>
                    <?= $customer_email ?><br>
                    <?= $customer_address ?>
                </div>
            </td>
        </tr>
    </table> -->

<!-- ================= COMPANY / BUYER ================= -->
<table class="party-table">
    <tr>
        <td width="50%">
            <div class="section-title">Company</div>
            <div class="info">
                <strong>AL ADEL AUTOMATIC DOORS TR LLC</strong><br>
                Al Aref Building, Office No. 14,<br>
                Industrial Area 18,<br>
                Sharjah, United Arab Emirates<br>
                +97165442460, +971502789725
            </div>
        </td>
        <td width="50%">
            <div class="section-title">Buyer</div>
            <div class="info">
                <?= $customer_name ?><br>
                <?= $contact_number ?><br>
                <?= $customer_email ?><br>
                <?= $customer_address ?>
            </div>
        </td>
    </tr>
</table>
    <!-- Project Info -->
    <table class="party-table" style="width:100%; border-collapse:collapse; margin-top:10px;">
        <tr>
            <td width="50%" style="border:1px solid #000; padding:8px;">
                Project name : <strong><?= $project_name ?></strong>
            </td>

            <td width="50%" style="border:1px solid #000; padding:8px;">
                Location : <strong><?= $project_location ?></strong>
            </td>
        </tr>
    </table>

    <div class="main-content">
        <!-- Products -->
        <table class="products" style="width:100%;">
    <thead>
       <tr>
    <th style="width:4%;">#</th>
    <th style="width:8%;">Reference</th>
    <th style="width:33%;">Product</th>

    <!-- <th style="width:6%;">Unit</th> -->
    <th style="width:6%;">Qty</th>

    <th style="width:10%;">Unit Price</th>
    <th style="width:10%;">Amount</th>
    <!-- <th style="width:8%;">Discount</th> -->
    <!-- <th style="width:10%;">Taxable</th> -->


</tr>
    </thead>
    <tbody>
                <?php
                $i = 1;
                foreach ($quotation_products as $products) { ?>
                    <tr>
                        <td><?= $i ?></td>
                        <!-- <td>
                            <?php if (!empty($products['item_image'])) { ?>
                                <img src="<?= base_url() ?>public/items/<?= $products['item_image'] ?>" width="50" height="50">
                            <?php } ?>
                        </td> -->
 <td><?= $products['item_code'] ?></td>
                        
                        <td style="font-weight:bold;">
                            <?= $products['item_name'] ?><br>
                         <span class="product-description">
<?= nl2br(
    preg_replace('/\n{2,}/', "\n",
        trim(
            strip_tags(
                preg_replace('/<p>(&nbsp;|\s)*<\/p>/', '', $products['prd_description'])
            )
        )
    )
) ?>
</span>
                        </td>
                        <!-- <td><?= $products['unit_name'] ?></td> -->
                        <td><?= number_format($products['qty'], 2) ?></td>
                        <td><?= number_format($products['unit_price'], 2) ?></td>
                        <td><?= number_format($products['qty'] * $products['unit_price'], 2) ?></td>
                        <!-- <td><?= number_format($products['discount_amount'], 2) ?></td> -->
                        <!-- <td><?= number_format($products['taxable_amount'], 2) ?></td> -->
                            <!-- <td><?= $products['warranty'] ?></td> -->

                    </tr>
                <?php $i++;
                } ?>
            </tbody>
        </table>
        <?php
$total_taxable = 0;
foreach ($quotation_products as $products) {
    $total_taxable += $products['taxable_amount'];
}
?>

        <!-- Totals -->
        <table style="width:100%; margin-top:10px;">
    <tr>
        <!-- LEFT: Amount in Words -->
        <td style="width:60%; vertical-align:top; font-size:12px; padding-right:10px;">
            <div style="border:1px solid #aaa; padding:8px; min-height:60px;">
                <strong>Amount in Words:</strong>
                <?= numberToWords((float)($quotation_details['grand_total'] ?? 0)); ?>
            </div>
        </td>

        <!-- RIGHT: Totals -->
        <td style="width:40%; vertical-align:top;">
            <table class="totals" style="width:100%;">
                <tr>
                    <td class="label">Subtotal:</td>
                    <td><?= number_format($quotation_details['sub_total'], 2) ?></td>
                </tr>
                <tr>
                    <td class="label">Other Charges:</td>
                    <td><?= number_format($quotation_details['other_charge'], 2) ?></td>
                </tr>
               <tr>
    <td class="label">Discount: ( <?= $quotation_details['discount_percentage'] ?? 0 ?>%)</td>
    <td>
        <?= number_format($quotation_details['discount_amount'] ?? 0, 2) ?>
    </td>
</tr>
              <tr>
    <td class="label">VAT:(<?= $quotation_details['vat_percentage'] ?? 0 ?>%)</td>
    <td>
        
        <?= number_format($quotation_details['vat_amount'] ?? 0, 2) ?>
    </td>
</tr>
                <tr>
                    <td class="label total">Grand Total:</td>
                    <td class="total"><?= number_format($quotation_details['grand_total'], 2) ?></td>
                </tr>
            </table>
        </td>
    </tr>
</table>

    <!-- Terms -->
    <!-- Terms -->
<div class="terms-section">

    <div class="terms-title">Terms and Conditions</div>

    <table class="terms-table">
        <tr>
            <td>Validity</td>
            <td><?= $quotation_details['validity'] ?></td>
        </tr>

        <tr>
            <td>Warranty</td>
            <td><?= $quotation_details['warranty'] ?></td>
        </tr>

        <tr>
            <td>Payment terms</td>
            <td><?= $quotation_details['payment_term'] ?></td>
        </tr>

        <tr>
            <td>Delivery terms</td>
            <td><?= $quotation_details['delivery_term'] ?></td>
        </tr>

        <tr>
            <td></td>
            <td><?= $quotation_details['terms_condition'] ?></td>
        </tr>
    </table>

</div>

   <!-- Footer -->
<div class="footer">
    <img src="<?= $footerPath ?>">
  
</div>


    
</body>

</html>