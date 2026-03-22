<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RareCare — Patients</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'DM Sans', sans-serif; }
        .font-sora { font-family: 'Sora', sans-serif; }
        .font-mono-dm { font-family: 'DM Mono', monospace; }
        .input-field {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(120,160,200,0.18);
            border-radius: 8px;
            padding: 10px 14px;
            color: #E8F2FF;
            font-size: 14px;
            width: 100%;
            outline: none;
            transition: border-color 0.2s, background 0.2s;
        }
        .input-field:focus {
            border-color: #4FC0E8;
            background: rgba(79,192,232,0.07);
        }
        .input-field::placeholder { color: #3A5570; }
        select.input-field option { background: #0F1E2E; color: #E8F2FF; }
        .card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 14px;
        }
        .card-highlight { border-color: rgba(79,192,232,0.35); }
        .badge-disease {
            font-size: 11px;
            color: #4FC0E8;
            background: rgba(79,192,232,0.08);
            border: 1px solid rgba(79,192,232,0.22);
            border-radius: 6px;
            padding: 2px 10px;
            font-family: 'DM Mono', monospace;
            display: inline-block;
        }
        .btn-primary {
            background: linear-gradient(135deg, #1A9BC9, #4FC0E8);
            border: none;
            border-radius: 9px;
            padding: 10px 26px;
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.2s, transform 0.15s;
        }
        .btn-primary:hover { opacity: 0.85; transform: translateY(-1px); }
        .btn-edit {
            background: rgba(79,192,232,0.08);
            border: 1px solid rgba(79,192,232,0.2);
            border-radius: 8px;
            padding: 6px 16px;
            color: #4FC0E8;
            font-size: 13px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-edit:hover { background: rgba(79,192,232,0.18); }
        .btn-delete {
            background: rgba(232,79,79,0.06);
            border: 1px solid rgba(232,79,79,0.18);
            border-radius: 8px;
            padding: 6px 16px;
            color: #E8706A;
            font-size: 13px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-delete:hover { background: rgba(232,79,79,0.15); }
        .btn-cancel {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 8px;
            padding: 8px 20px;
            color: #7B98B2;
            font-size: 13px;
            cursor: pointer;
        }
        .btn-cancel:hover { background: rgba(255,255,255,0.09); }
        .label-field {
            font-size: 11px;
            font-family: 'DM Mono', monospace;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #7B98B2;
            display: block;
            margin-bottom: 6px;
        }
        .alert-success {
            background: rgba(79,232,160,0.1);
            border: 1px solid rgba(79,232,160,0.3);
            border-radius: 10px;
            padding: 12px 18px;
            color: #4FE8A0;
            font-family: 'DM Mono', monospace;
            font-size: 13px;
        }
        .alert-error {
            background: rgba(232,79,79,0.08);
            border: 1px solid rgba(232,79,79,0.25);
            border-radius: 10px;
            padding: 12px 18px;
            color: #E8706A;
            font-size: 13px;
        }
        .confirm-box {
            background: rgba(232,79,79,0.07);
            border: 1px solid rgba(232,79,79,0.25);
            border-radius: 10px;
            padding: 14px 18px;
            margin-top: 6px;
        }
        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, #0E3050, #1A5278);
            border: 1px solid rgba(79,192,232,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            color: #4FC0E8;
            font-weight: 700;
            flex-shrink: 0;
            font-family: 'Sora', sans-serif;
        }
    </style>
</head>
<body style="min-height:100vh; background: linear-gradient(135deg, #08111C 0%, #0C1F30 60%, #081828 100%); color: #E8F2FF; padding: 40px 24px;">

<div style="max-width: 1100px; margin: 0 auto;">

    {{-- ─── HEADER ──────────────────────────────────────────── --}}
    <div style="margin-bottom: 48px;">
        <div style="display:flex; align-items:center; gap:14px; margin-bottom:6px;">
            <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#1A9BC9,#4FC0E8);display:flex;align-items:center;justify-content:center;font-size:18px;">⚕</div>
            <span class="font-sora" style="font-size:26px;font-weight:700;letter-spacing:-0.02em;background:linear-gradient(90deg,#E8F2FF,#4FC0E8);-webkit-background-clip:text;-webkit-text-fill-color:transparent;">
                RareCare
            </span>
            <span class="font-mono-dm" style="font-size:11px;color:#4FC0E8;background:rgba(79,192,232,0.1);border:1px solid rgba(79,192,232,0.25);border-radius:99px;padding:3px 12px;letter-spacing:0.08em;">
                PATIENT REGISTRY
            </span>
        </div>
        <p style="color:#4A6580;font-size:14px;margin-left:50px;">Patient records management — Rare diseases</p>
    </div>

    {{-- ─── FLASH MESSAGES ──────────────────────────────────── --}}
    @if(session('success'))
        <div class="alert-success" style="margin-bottom:24px;">✓ {{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-error" style="margin-bottom:24px;">
            <strong style="display:block;margin-bottom:4px;">Please fix the following errors:</strong>
            <ul style="list-style:disc;padding-left:18px;margin:0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ─── CREATE FORM ─────────────────────────────────────── --}}
    <div class="card card-highlight" style="padding:28px;margin-bottom:32px;">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:24px;">
            <div style="width:28px;height:28px;border-radius:8px;background:rgba(79,192,232,0.15);display:flex;align-items:center;justify-content:center;color:#4FC0E8;font-size:16px;font-weight:700;">+</div>
            <span class="font-sora" style="font-size:16px;font-weight:600;color:#C8E0F4;">New Patient</span>
        </div>

        <form action="{{ route('patients.store') }}" method="POST">
            @csrf
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:16px;margin-bottom:22px;">
                <div>
                    <label class="label-field">Full Name</label>
                    <input type="text" name="fullname" class="input-field" placeholder="John Doe" value="{{ old('fullname') }}" required>
                </div>
                <div>
                    <label class="label-field">Email</label>
                    <input type="email" name="email" class="input-field" placeholder="patient@email.com" value="{{ old('email') }}" required>
                </div>
                <div>
                    <label class="label-field">Phone Number</label>
                    <input type="text" name="phone_number" class="input-field" placeholder="+1 000 000 0000" value="{{ old('phone_number') }}">
                </div>
                <div>
                    <label class="label-field">Address</label>
                    <input type="text" name="address" class="input-field" placeholder="City, Zip Code" value="{{ old('address') }}">
                </div>
                <div>
                    <label class="label-field">Rare Disease</label>
                    <select name="disease" class="input-field" required>
                        <option value="">Select a disease</option>
                        <option value="Marfan Syndrome" {{ old('disease') == 'Marfan Syndrome' ? 'selected' : '' }}>Marfan Syndrome</option>
                        <option value="Wilson's Disease" {{ old('disease') == "Wilson's Disease" ? 'selected' : '' }}>Wilson's Disease</option>
                        <option value="Phenylketonuria" {{ old('disease') == 'Phenylketonuria' ? 'selected' : '' }}>Phenylketonuria</option>
                        <option value="Cystic Fibrosis" {{ old('disease') == 'Cystic Fibrosis' ? 'selected' : '' }}>Cystic Fibrosis</option>
                        <option value="Amyloidosis" {{ old('disease') == 'Amyloidosis' ? 'selected' : '' }}>Amyloidosis</option>
                        <option value="Gaucher's Disease" {{ old('disease') == "Gaucher's Disease" ? 'selected' : '' }}>Gaucher's Disease</option>
                        <option value="Turner Syndrome" {{ old('disease') == 'Turner Syndrome' ? 'selected' : '' }}>Turner Syndrome</option>
                        <option value="Other" {{ old('disease') == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn-primary">Register Patient</button>
        </form>
    </div>

    {{-- ─── PATIENT LIST ─────────────────────────────────────── --}}
    <div>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
            <span class="font-sora" style="font-size:16px;font-weight:600;color:#C8E0F4;">Patient Records</span>
            <span class="font-mono-dm" style="font-size:12px;color:#4A6580;background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.06);border-radius:99px;padding:4px 14px;">
                {{ $patients->count() }} patient{{ $patients->count() !== 1 ? 's' : '' }}
            </span>
        </div>

        @if($patients->isEmpty())
            <div style="text-align:center;padding:48px 24px;color:#2A3F55;border:1px dashed rgba(79,192,232,0.12);border-radius:16px;">
                <div style="font-size:32px;margin-bottom:8px;">🩺</div>
                <div class="font-mono-dm" style="font-size:13px;">No patients registered yet.</div>
            </div>
        @else
            <div style="display:flex;flex-direction:column;gap:12px;">
                @foreach($patients as $patient)
                    <div>
                        {{-- PATIENT ROW --}}
                        <div class="card {{ session('editing') == $patient->id ? 'card-highlight' : '' }}" style="padding:18px 22px;" id="patient-{{ $patient->id }}">

                            @if(session('editing') == $patient->id)
                                {{-- ── EDIT FORM ── --}}
                                <div style="margin-bottom:14px;">
                                    <span class="font-mono-dm" style="font-size:11px;color:#4FC0E8;letter-spacing:0.1em;text-transform:uppercase;">✎ Editing record</span>
                                </div>
                                <form action="{{ route('patients.update', $patient->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:14px;margin-bottom:18px;">
                                        <div>
                                            <label class="label-field">Full Name</label>
                                            <input type="text" name="fullname" class="input-field" value="{{ old('fullname', $patient->fullname) }}" required>
                                        </div>
                                        <div>
                                            <label class="label-field">Email</label>
                                            <input type="email" name="email" class="input-field" value="{{ old('email', $patient->email) }}" required>
                                        </div>
                                        <div>
                                            <label class="label-field">Phone Number</label>
                                            <input type="text" name="phone_number" class="input-field" value="{{ old('phone_number', $patient->phone_number) }}">
                                        </div>
                                        <div>
                                            <label class="label-field">Address</label>
                                            <input type="text" name="address" class="input-field" value="{{ old('address', $patient->address) }}">
                                        </div>
                                        <div>
                                            <label class="label-field">Rare Disease</label>
                                            <select name="disease" class="input-field" required>
                                                <option value="">Select a disease</option>
                                                @foreach(['Marfan Syndrome', "Wilson's Disease", 'Phenylketonuria', 'Cystic Fibrosis', 'Amyloidosis', "Gaucher's Disease", 'Turner Syndrome', 'Other'] as $d)
                                                    <option value="{{ $d }}" {{ old('disease', $patient->disease) == $d ? 'selected' : '' }}>{{ $d }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div style="display:flex;gap:10px;">
                                        <button type="submit" class="btn-primary" style="padding:9px 22px;font-size:13px;">Save Changes</button>
                                        <a href="{{ route('patients.index') }}" class="btn-cancel" style="text-decoration:none;display:inline-flex;align-items:center;">Cancel</a>
                                    </div>
                                </form>

                            @else
                                {{-- ── PATIENT INFO ROW ── --}}
                                <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
                                    <div class="avatar">{{ strtoupper(substr($patient->fullname, 0, 1)) }}</div>

                                    <div style="flex:1;min-width:150px;">
                                        <div class="font-sora" style="font-size:15px;font-weight:600;color:#E8F2FF;margin-bottom:3px;">{{ $patient->fullname }}</div>
                                        <div style="font-size:13px;color:#4A6580;">{{ $patient->email }}</div>
                                    </div>

                                    <div style="display:flex;gap:22px;flex-wrap:wrap;">
                                        <div>
                                            <div class="font-mono-dm" style="font-size:10px;color:#4A6580;letter-spacing:0.1em;text-transform:uppercase;margin-bottom:3px;">Phone</div>
                                            <div style="font-size:13px;color:#A8C4DC;">{{ $patient->phone_number ?? '—' }}</div>
                                        </div>
                                        <div>
                                            <div class="font-mono-dm" style="font-size:10px;color:#4A6580;letter-spacing:0.1em;text-transform:uppercase;margin-bottom:3px;">Address</div>
                                            <div style="font-size:13px;color:#A8C4DC;">{{ $patient->address ?? '—' }}</div>
                                        </div>
                                        <div>
                                            <div class="font-mono-dm" style="font-size:10px;color:#4A6580;letter-spacing:0.1em;text-transform:uppercase;margin-bottom:3px;">Disease</div>
                                            <span class="badge-disease">{{ $patient->disease }}</span>
                                        </div>
                                    </div>

                                    <div style="display:flex;gap:8px;margin-left:auto;">
                                        {{-- Edit: set session via GET or use a dedicated route --}}
                                        <a href="{{ route('patients.edit', $patient->id) }}" class="btn-edit" style="text-decoration:none;">Edit</a>

                                        {{-- Delete trigger button --}}
                                        <button class="btn-delete" onclick="toggleConfirm('confirm-{{ $patient->id }}')">Delete</button>
                                    </div>
                                </div>
                            @endif
                        </div>

                        {{-- DELETE CONFIRMATION BOX --}}
                        <div class="confirm-box" id="confirm-{{ $patient->id }}" style="display:none;">
                            <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
                                <span class="font-mono-dm" style="font-size:13px;color:#E8706A;">
                                    Confirm deletion of <strong>{{ $patient->fullname }}</strong>?
                                </span>
                                <form action="{{ route('patients.destroy', $patient->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background:#C0392B;border:none;border-radius:7px;padding:7px 18px;color:#fff;font-size:13px;font-weight:600;cursor:pointer;margin-right:8px;">
                                        Confirm Delete
                                    </button>
                                </form>
                                <button class="btn-cancel" onclick="toggleConfirm('confirm-{{ $patient->id }}')">Cancel</button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- ── PAGINATION ── --}}
            <!-- @if($patients->hasPages())
                <div style="margin-top:28px;">
                    {{ $patients->links() }}
                </div>
            @endif -->
        @endif
    </div>

</div>

<script>
    function toggleConfirm(id) {
        const box = document.getElementById(id);
        box.style.display = box.style.display === 'none' ? 'flex' : 'none';
        if (box.style.display === 'flex') {
            box.style.flexDirection = 'column';
        }
    }
</script>

</body>
</html>