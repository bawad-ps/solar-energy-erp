<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>فاتورة رقم {{ $invoice->invoice_number }}</title>
    <style>
        /* استخدام الخط المدمج في mPDF المخصص للعربية */
        body {
            font-family: 'xbriyaz', sans-serif;
            font-size: 14px;
        }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 20px; }
        .details { margin-bottom: 20px; width: 100%; }
        .details th { text-align: right; width: 150px; padding: 5px; }
        .details td { text-align: right; padding: 5px; }
        table.items { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table.items th, table.items td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        table.items th { background-color: #f7f7f7; }
        .total { text-align: left; font-size: 18px; font-weight: bold; margin-top: 20px; padding: 10px; background: #eaf5ee; }
    </style>
</head>
<body>

<div class="header">
    <h1>SolarERP</h1>
    <h2>فاتورة ضريبية</h2>
</div>

<table class="details">
    <tr>
        <th>رقم الفاتورة:</th>
        <td>{{ $invoice->invoice_number }}</td>
    </tr>
    <tr>
        <th>اسم العميل:</th>
        <td>{{ $invoice->customer->name ?? 'غير محدد' }}</td>
    </tr>
    <tr>
        <th>المشروع:</th>
        <td>{{ $invoice->project->title ?? 'غير محدد' }}</td>
    </tr>
</table>

<table class="items">
    <thead>
    <tr>
        <th>البيان</th>
        <th>تاريخ الاستحقاق</th>
        <th>الحالة</th>
    </tr>
    </thead>
    <tbody>
    <tr>
        <td>أعمال تركيب وتشغيل وتوريد معدات</td>
        <td>{{ $invoice->due_date }}</td>
        <td>{{ $invoice->status }}</td>
    </tr>
    </tbody>
</table>

<div class="total">
    الإجمالي: ${{ number_format($invoice->total_amount, 2) }}
</div>

</body>
</html>
