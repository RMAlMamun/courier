<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CourierSwift Operations</title>
    <style>
        :root {
            --ink: #18202f;
            --muted: #667085;
            --line: #d9dee8;
            --panel: #ffffff;
            --page: #f5f7fb;
            --green: #147a5c;
            --amber: #a45f00;
            --red: #b42318;
            --blue: #255fc6;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--page);
            color: var(--ink);
            font-family: Arial, Helvetica, sans-serif;
        }
        a { color: inherit; }
        .shell { max-width: 1240px; margin: 0 auto; padding: 24px; }
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 22px;
        }
        .brand { display: flex; flex-direction: column; gap: 4px; }
        .brand strong { font-size: 1.45rem; line-height: 1.1; }
        .brand span, .muted { color: var(--muted); font-size: .92rem; }
        .badge {
            display: inline-flex;
            align-items: center;
            min-height: 34px;
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 0 12px;
            background: #fff;
            color: var(--green);
            font-weight: 700;
            font-size: .86rem;
        }
        .grid { display: grid; gap: 16px; }
        .metrics { grid-template-columns: repeat(5, minmax(0, 1fr)); margin-bottom: 16px; }
        .metric, .panel, .shipment {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 8px;
        }
        .metric { padding: 16px; }
        .metric span { color: var(--muted); font-size: .82rem; }
        .metric strong { display: block; margin-top: 8px; font-size: 1.65rem; line-height: 1; }
        .layout { grid-template-columns: 390px minmax(0, 1fr); align-items: start; }
        .panel { padding: 18px; }
        h1, h2 { margin: 0; }
        h2 { font-size: 1rem; margin-bottom: 14px; }
        .form-grid { display: grid; gap: 12px; }
        label { display: grid; gap: 6px; color: var(--muted); font-size: .8rem; font-weight: 700; }
        input, select, textarea {
            width: 100%;
            min-height: 40px;
            border: 1px solid var(--line);
            border-radius: 6px;
            padding: 9px 10px;
            background: #fff;
            color: var(--ink);
        }
        textarea { min-height: 72px; resize: vertical; }
        .two { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .button {
            min-height: 42px;
            border: 0;
            border-radius: 6px;
            padding: 0 14px;
            background: var(--blue);
            color: #fff;
            font-weight: 700;
            cursor: pointer;
        }
        .button.secondary { background: #202939; }
        .notice {
            margin-bottom: 16px;
            padding: 12px 14px;
            border-radius: 8px;
            border: 1px solid #acd7c8;
            background: #eefbf6;
            color: var(--green);
            font-weight: 700;
        }
        .errors {
            margin-bottom: 16px;
            padding: 12px 14px;
            border-radius: 8px;
            border: 1px solid #f0b8b3;
            background: #fff4f2;
            color: var(--red);
        }
        .shipments { display: grid; gap: 10px; }
        .shipment {
            display: grid;
            grid-template-columns: minmax(210px, 1.2fr) minmax(160px, .7fr) minmax(330px, 1.2fr);
            gap: 14px;
            padding: 14px;
            align-items: center;
        }
        .tracking { display: grid; gap: 4px; }
        .tracking strong { font-size: .98rem; }
        .status {
            display: inline-flex;
            width: max-content;
            padding: 4px 8px;
            border-radius: 999px;
            font-size: .76rem;
            font-weight: 700;
            background: #eef2ff;
            color: var(--blue);
        }
        .status.delivered { background: #ecfdf3; color: var(--green); }
        .status.exception { background: #fff1f0; color: var(--red); }
        .status.booking { background: #fff8e6; color: var(--amber); }
        .mini-form { display: grid; grid-template-columns: 150px minmax(100px, 1fr) 74px; gap: 8px; }
        .empty { padding: 30px; text-align: center; color: var(--muted); border: 1px dashed var(--line); border-radius: 8px; }

        @media (max-width: 980px) {
            .metrics { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .layout, .shipment { grid-template-columns: 1fr; }
        }

        @media (max-width: 560px) {
            .shell { padding: 16px; }
            .topbar, .two, .mini-form { grid-template-columns: 1fr; display: grid; }
            .metrics { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <main class="shell">
        <header class="topbar">
            <div class="brand">
                <strong>CourierSwift Operations</strong>
                <span>Frontend dashboard, Laravel backend, database-backed shipment workflow</span>
            </div>
            <span class="badge">CI/CD ready</span>
        </header>

        @if (session('success'))
            <div class="notice">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="errors">
                {{ $errors->first() }}
            </div>
        @endif

        <section class="grid metrics" aria-label="Courier metrics">
            <div class="metric"><span>Total shipments</span><strong>{{ $metrics['totalShipments'] }}</strong></div>
            <div class="metric"><span>Pending pickup</span><strong>{{ $metrics['pendingPickups'] }}</strong></div>
            <div class="metric"><span>In transit</span><strong>{{ $metrics['inTransit'] }}</strong></div>
            <div class="metric"><span>Delivered today</span><strong>{{ $metrics['deliveredToday'] }}</strong></div>
            <div class="metric"><span>Monthly revenue</span><strong>${{ number_format($metrics['monthlyRevenue'], 2) }}</strong></div>
        </section>

        <section class="grid layout">
            <aside class="panel">
                <h2>Create Shipment</h2>
                <form class="form-grid" method="POST" action="{{ route('shipments.store') }}">
                    @csrf
                    <div class="grid two">
                        <label>Customer
                            <input name="customer_name" value="{{ old('customer_name') }}" required>
                        </label>
                        <label>Customer phone
                            <input name="customer_phone" value="{{ old('customer_phone') }}" required>
                        </label>
                    </div>
                    <label>Customer email
                        <input type="email" name="customer_email" value="{{ old('customer_email') }}">
                    </label>
                    <label>Customer address
                        <textarea name="customer_address" required>{{ old('customer_address') }}</textarea>
                    </label>
                    <div class="grid two">
                        <label>Recipient
                            <input name="recipient_name" value="{{ old('recipient_name') }}" required>
                        </label>
                        <label>Recipient phone
                            <input name="recipient_phone" value="{{ old('recipient_phone') }}" required>
                        </label>
                    </div>
                    <label>Pickup address
                        <textarea name="pickup_address" required>{{ old('pickup_address') }}</textarea>
                    </label>
                    <label>Delivery address
                        <textarea name="delivery_address" required>{{ old('delivery_address') }}</textarea>
                    </label>
                    <div class="grid two">
                        <label>Weight kg
                            <input type="number" name="package_weight" min="0.1" max="1000" step="0.1" value="{{ old('package_weight', '1.0') }}" required>
                        </label>
                        <label>Fee
                            <input type="number" name="fee" min="0" step="0.01" value="{{ old('fee', '120') }}" required>
                        </label>
                    </div>
                    <div class="grid two">
                        <label>Service
                            <select name="service_type" required>
                                <option value="standard">Standard</option>
                                <option value="express">Express</option>
                                <option value="same_day">Same day</option>
                            </select>
                        </label>
                        <label>Agent
                            <select name="delivery_agent_id">
                                <option value="">Unassigned</option>
                                @foreach ($agents as $agent)
                                    <option value="{{ $agent->id }}">{{ $agent->name }} - {{ $agent->zone }}</option>
                                @endforeach
                            </select>
                        </label>
                    </div>
                    <label>Expected delivery
                        <input type="datetime-local" name="expected_delivery_at" value="{{ old('expected_delivery_at') }}">
                    </label>
                    <button class="button" type="submit">Create shipment</button>
                </form>
            </aside>

            <section class="panel">
                <h2>Recent Shipments</h2>
                <div class="shipments">
                    @forelse ($shipments as $shipment)
                        <article class="shipment">
                            <div class="tracking">
                                <strong>{{ $shipment->tracking_number }}</strong>
                                <span class="muted">{{ $shipment->customer->name }} to {{ $shipment->recipient_name }}</span>
                                <span class="status {{ $shipment->status }}">{{ str_replace('_', ' ', $shipment->status) }}</span>
                            </div>
                            <div>
                                <strong>{{ ucfirst(str_replace('_', ' ', $shipment->service_type)) }}</strong>
                                <div class="muted">{{ $shipment->deliveryAgent?->name ?? 'Unassigned' }}</div>
                                <div class="muted">{{ $shipment->package_weight }} kg - ${{ number_format($shipment->fee, 2) }}</div>
                            </div>
                            <form class="mini-form" method="POST" action="{{ route('shipments.update-status', $shipment) }}">
                                @csrf
                                @method('PATCH')
                                <select name="status" aria-label="Status">
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status }}" @selected($shipment->status === $status)>
                                            {{ str_replace('_', ' ', $status) }}
                                        </option>
                                    @endforeach
                                </select>
                                <input name="location" placeholder="Location">
                                <button class="button secondary" type="submit">Update</button>
                            </form>
                        </article>
                    @empty
                        <div class="empty">No shipments yet.</div>
                    @endforelse
                </div>
            </section>
        </section>
    </main>
</body>
</html>
