<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Employee Entry Form</title>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

  <style>
    :root{
      --text: #0f172a;
      --muted: #475569;
      --border: rgba(15, 23, 42, .12);
      --card: rgba(255,255,255,.88);

      /* Color palette */
      --pink: #ff4d8d;
      --purple: #7c3aed;
      --blue: #2563eb;
      --cyan: #06b6d4;
      --green: #22c55e;
      --amber: #f59e0b;
      --red: #ef4444;

      --shadow: 0 18px 50px rgba(2, 6, 23, .12);
      --radius: 18px;
    }

    *{ box-sizing: border-box; }
    body{
      margin:0;
      font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
      color: var(--text);
      padding: 26px;

      /* Colorful background */
      background:
        radial-gradient(900px 380px at 10% 8%, rgba(255,77,141,.35), transparent 60%),
        radial-gradient(950px 420px at 90% 0%, rgba(6,182,212,.35), transparent 55%),
        radial-gradient(900px 420px at 30% 95%, rgba(34,197,94,.25), transparent 55%),
        radial-gradient(900px 420px at 80% 85%, rgba(245,158,11,.22), transparent 55%),
        linear-gradient(180deg, #f8fbff 0%, #f3f7ff 40%, #f7fbff 100%);
    }

    .container{ max-width: 980px; margin: 0 auto; }

    .header{
      display:flex;
      align-items:flex-start;
      justify-content: space-between;
      gap: 16px;
      margin-bottom: 16px;
    }

    h2{
      margin: 0;
      font-size: 28px;
      letter-spacing: .2px;
      line-height: 1.15;
      background: linear-gradient(90deg, var(--pink), var(--purple), var(--blue), var(--cyan));
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }

    .subtitle{
      margin-top: 8px;
      color: var(--muted);
      font-size: 14px;
      line-height: 1.5;
    }

    .badge{
      font-size: 12px;
      padding: 7px 12px;
      border-radius: 999px;
      white-space: nowrap;
      color: #0b1220;
      border: 1px solid rgba(0,0,0,.08);
      background:
        linear-gradient(135deg, rgba(255,255,255,.85), rgba(255,255,255,.55)),
        linear-gradient(135deg, rgba(255,77,141,.25), rgba(6,182,212,.25));
      box-shadow: 0 10px 20px rgba(2, 6, 23, .08);
      backdrop-filter: blur(10px);
    }

    .card{
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      overflow: hidden;
      border: 1px solid rgba(255,255,255,.6);
      background: var(--card);
      backdrop-filter: blur(12px);
    }

    .card-head{
      padding: 16px 18px;
      display:flex;
      align-items:center;
      justify-content: space-between;
      gap: 12px;

      /* Colorful header bar */
      background:
        linear-gradient(135deg, rgba(124,58,237,.20), rgba(37,99,235,.18), rgba(6,182,212,.16)),
        linear-gradient(180deg, rgba(255,255,255,.7), rgba(255,255,255,.35));
      border-bottom: 1px solid rgba(15, 23, 42, .10);
    }

    .card-head strong{
      font-size: 15px;
      letter-spacing: .2px;
    }

    .success{
      margin: 14px 18px 0;
      padding: 12px 14px;
      border-radius: 14px;
      border: 1px solid rgba(34,197,94,.35);
      background: linear-gradient(135deg, rgba(34,197,94,.20), rgba(6,182,212,.12));
      color: #064e3b;
      font-weight: 700;
      display:flex;
      align-items:center;
      gap: 10px;
    }
    .success::before{
      content:"✓";
      width: 22px;
      height: 22px;
      border-radius: 999px;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      background: rgba(34,197,94,.22);
      border: 1px solid rgba(34,197,94,.35);
      font-weight: 900;
    }

    form{ padding: 18px; }

    .grid{
      display:grid;
      grid-template-columns: repeat(12, 1fr);
      gap: 12px;
    }

    .field{
      grid-column: span 6;
      display:flex;
      flex-direction:column;
      gap: 6px;
    }
    .field.third{ grid-column: span 4; }
    .field.twoThird{ grid-column: span 8; }

    label{
      font-size: 12px;
      color: var(--muted);
      font-weight: 700;
      letter-spacing: .2px;
    }

    input{
      width: 100%;
      padding: 11px 12px;
      border-radius: 14px;
      border: 1px solid rgba(15, 23, 42, .12);
      background: rgba(255,255,255,.9);
      outline: none;
      transition: .2s ease;
      font-size: 14px;
      box-shadow: 0 8px 18px rgba(2, 6, 23, .06);
    }

    input:focus{
      border-color: rgba(124,58,237,.45);
      box-shadow:
        0 0 0 4px rgba(124,58,237,.14),
        0 10px 25px rgba(37,99,235,.12);
      transform: translateY(-1px);
    }

    .actions{
      display:flex;
      gap: 10px;
      align-items:center;
      justify-content: flex-end;
      margin-top: 16px;
      flex-wrap: wrap;
    }

    .btn{
      appearance: none;
      border: 0;
      border-radius: 14px;
      padding: 10px 14px;
      cursor: pointer;
      font-weight: 800;
      font-size: 14px;
      transition: .2s ease;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      gap: 8px;
      text-decoration: none;
      user-select: none;
      box-shadow: 0 14px 30px rgba(2, 6, 23, .12);
    }

    /* Gradient primary */
    .btn-primary{
      color: #fff;
      background: linear-gradient(90deg, var(--pink), var(--purple), var(--blue));
    }
    .btn-primary:hover{ transform: translateY(-2px); filter: brightness(1.05); }
    .btn-primary:active{ transform: translateY(0); }

    /* Colorful ghost */
    .btn-ghost{
      color: #0b1220;
      border: 1px solid rgba(0,0,0,.10);
      background:
        linear-gradient(135deg, rgba(255,255,255,.85), rgba(255,255,255,.55)),
        linear-gradient(90deg, rgba(6,182,212,.18), rgba(245,158,11,.16), rgba(255,77,141,.16));
      backdrop-filter: blur(10px);
    }
    .btn-ghost:hover{ transform: translateY(-2px); }

    @media (max-width: 860px){
      .field{ grid-column: span 12; }
      .header{ flex-direction: column; align-items: flex-start; }
      .actions{ justify-content: stretch; }
      .btn{ width: 100%; }
    }
  </style>
</head>

<body>
  <div class="container">

    <div class="header">
      <div>
        <h2>Employee Entry Form</h2>
        <div class="subtitle">Add a new employee record. All fields are required.</div>
      </div>
      
    </div>

    <div class="card">
      <div class="card-head">
        <strong>Employee Details</strong>
        <span class="badge">Secure Form</span>
      </div>

      @if(session('success'))
        <p class="success">{{ session('success') }}</p>
      @endif

      <form method="POST" action="{{ route('employee.store') }}">
        @csrf

        <div class="grid">
          <div class="field twoThird">
            <label for="name">Name</label>
            <input id="name" type="text" name="name" placeholder="e.g., Jakir Hossain" required>
          </div>

          <div class="field third">
            <label for="age">Age</label>
            <input id="age" type="number" name="age" placeholder="e.g., 24" min="1" required>
          </div>

          <div class="field">
            <label for="position">Position</label>
            <input id="position" type="text" name="position" placeholder="e.g., Software Engineer" required>
          </div>

          <div class="field">
            <label for="office">Office</label>
            <input id="office" type="text" name="office" placeholder="e.g., Dhaka" required>
          </div>

          <div class="field">
            <label for="start_date">Start Date</label>
            <input id="start_date" type="date" name="start_date" required>
          </div>

          <div class="field">
            <label for="salary">Salary</label>
            <input id="salary" type="number" name="salary" placeholder="e.g., 50000" min="0" required>
          </div>
        </div>

        <div class="actions">
          <a class="btn btn-ghost" href="{{ route('employee.list') }}" target="_blank" rel="noopener">
            Show Employee List
          </a>

          <button type="submit" class="btn btn-primary">
            Save Employee
          </button>
        </div>
      </form>
    </div>

  </div>
</body>
</html>
