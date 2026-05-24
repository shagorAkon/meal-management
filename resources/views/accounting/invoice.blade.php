<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ledger Invoice - {{ $closing->month }}</title>
    
    <!-- Google Fonts: Outfit -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #ffffff;
            color: #1e293b;
            padding: 40px;
        }
        .invoice-box {
            max-width: 1000px;
            margin: auto;
            border: 1px solid #e2e8f0;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }
        .header-title {
            color: #2563eb;
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        .table-invoice th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 600;
            border-bottom: 2px solid #cbd5e1;
        }
        .table-invoice td {
            vertical-align: middle;
            border-bottom: 1px solid #e2e8f0;
        }
        .badge-due {
            background-color: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fee2e2;
            font-weight: 600;
            padding: 4px 8px;
            border-radius: 4px;
        }
        .badge-surplus {
            background-color: #f0fdf4;
            color: #15803d;
            border: 1px solid #dcfce7;
            font-weight: 600;
            padding: 4px 8px;
            border-radius: 4px;
        }
        .signature-line {
            border-top: 1px solid #94a3b8;
            width: 200px;
            margin-top: 50px;
            display: inline-block;
            text-align: center;
            font-size: 0.9rem;
            color: #475569;
        }
        @media print {
            body {
                padding: 0;
            }
            .invoice-box {
                border: none;
                box-shadow: none;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

<div class="invoice-box">
    <!-- Top toolbar / print trigger -->
    <div class="text-end mb-4 no-print">
        <button class="btn btn-primary px-4" onclick="window.print();">
            <i class="fa-solid fa-print me-1"></i> Print / Save PDF
        </button>
    </div>

    <!-- Mess Header details -->
    <div class="row align-items-center mb-5">
        <div class="col-8">
            <h1 class="header-title mb-1"><i class="fa-solid fa-utensils me-2"></i>{{ $closing->mess->name }}</h1>
            <p class="text-muted mb-0">{{ $closing->mess->address ?? 'Address not updated' }}</p>
        </div>
        <div class="col-4 text-end">
            <h4 class="fw-bold mb-1 text-uppercase text-secondary">Closing Summary</h4>
            <span class="fs-5 text-primary fw-medium">{{ date('F Y', strtotime($closing->month . '-01')) }}</span>
        </div>
    </div>

    <!-- Metrics Breakdown Cards -->
    <div class="row g-3 text-center mb-5">
        <div class="col-4">
            <div class="p-3 bg-light border rounded">
                <span class="text-muted small d-block mb-1">Total Meals</span>
                <span class="fs-4 fw-bold text-dark">{{ number_format($closing->total_meals, 1) }}</span>
            </div>
        </div>
        <div class="col-4">
            <div class="p-3 bg-light border rounded">
                <span class="text-muted small d-block mb-1">Total Expenses</span>
                <span class="fs-4 fw-bold text-dark">৳{{ number_format($closing->total_expenses, 2) }}</span>
            </div>
        </div>
        <div class="col-4">
            <div class="p-3 bg-light border rounded" style="background-color: #eff6ff !important; border-color: #bfdbfe !important;">
                <span class="text-primary small d-block mb-1">Final Meal Rate</span>
                <span class="fs-4 fw-bold text-primary">৳{{ number_format($closing->meal_rate, 4) }}</span>
            </div>
        </div>
    </div>

    <!-- Dues Breakdown Ledger table -->
    <h5 class="fw-bold mb-3"><i class="fa-solid fa-receipt text-primary me-1"></i> Member Dues Breakdown</h5>
    <table class="table table-invoice table-bordered align-middle">
        <thead>
            <tr class="text-center">
                <th scope="col" class="text-start">Member Name</th>
                <th scope="col">Room</th>
                <th scope="col">Total Meals</th>
                <th scope="col">Meal Cost</th>
                <th scope="col">Deposited</th>
                <th scope="col">Bazaar Spent</th>
                <th scope="col">Net Balance</th>
            </tr>
        </thead>
        <tbody>
            @foreach($closing->dues as $due)
                <tr class="text-center">
                    <td class="text-start fw-semibold">{{ $due->member->name }}</td>
                    <td>{{ $due->member->room->room_no ?? 'N/A' }}</td>
                    <td>{{ number_format($due->total_meals, 1) }}</td>
                    <td>৳{{ number_format($due->total_cost, 2) }}</td>
                    <td class="text-primary">৳{{ number_format($due->total_deposit, 2) }}</td>
                    <td class="text-success">৳{{ number_format($due->total_bazaar_paid, 2) }}</td>
                    <td>
                        @if($due->balance >= 0)
                            <span class="badge-surplus">
                                + ৳{{ number_format($due->balance, 2) }} (Credit)
                            </span>
                        @else
                            <span class="badge-due">
                                - ৳{{ number_format(abs($due->balance), 2) }} (Due)
                            </span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Signature pad sections -->
    <div class="d-flex justify-content-between mt-5 pt-5">
        <div class="signature-line">
            Prepared By (Manager)
        </div>
        <div class="signature-line">
            Verified By (Members)
        </div>
    </div>
</div>

</body>
</html>
