<div class="toolbar" style="margin-bottom: 20px; display: flex; justify-content: space-between;">
    <h3>تفاصيل الفاتورة #{{ $invoice->invoice_number }}</h3>
    <div>
        <a href="{{ route('invoices.download', $invoice) }}" class="btn btn-outline">
            <i class="icon-download"></i> تحميل PDF
        </a>
        <button class="btn btn-primary" onclick="window.print()">طباعة</button>
    </div>
</div>
