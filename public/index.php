<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';

if (logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$title = 'Track your spending';
require __DIR__ . '/../includes/header.php';
?>
<section class="landing-hero">
    <div>
        <div class="eyebrow">PERSONAL FINANCE, SIMPLIFIED</div>
        <h1>Know where every taka <em>goes.</em></h1>
        <p class="landing-lead">PennyTrack is a focused expense journal for students and everyday planners. Log what you spend, sort it by category and see your month at a glance.</p>
        <div class="landing-actions">
            <a class="btn primary" href="register.php">Create an account</a>
            <a class="btn secondary" href="login.php">Log in</a>
        </div>
    </div>
    <div class="landing-preview">
        <div class="stat-card accent">
            <span>This month</span>
            <strong>৳12,450.00</strong>
            <small>Sample preview</small>
        </div>
        <div class="panel">
            <div class="panel-head">
                <div>
                    <h2>Recent transactions</h2>
                    <p class="muted">Your latest entries</p>
                </div>
            </div>
            <div class="transaction-list">
                <div class="transaction">
                    <div class="category-dot food"></div>
                    <div class="transaction-main"><strong>Lunch at campus</strong><span>Food</span></div>
                    <strong class="amount">৳180.00</strong>
                </div>
                <div class="transaction">
                    <div class="category-dot transport"></div>
                    <div class="transaction-main"><strong>Bus fare</strong><span>Transport</span></div>
                    <strong class="amount">৳60.00</strong>
                </div>
                <div class="transaction">
                    <div class="category-dot education"></div>
                    <div class="transaction-main"><strong>Lab notebook</strong><span>Education</span></div>
                    <strong class="amount">৳250.00</strong>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="landing-section">
    <div class="eyebrow">WHAT YOU GET</div>
    <h2 class="landing-title">Everything you need, nothing you don't.</h2>
    <div class="landing-grid">
        <div class="panel">
            <div class="landing-icon">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14" /></svg>
            </div>
            <h2>Add expenses in seconds</h2>
            <p class="muted">Record a title, amount, category and date, and edit or delete an entry whenever you need to.</p>
        </div>
        <div class="panel">
            <div class="landing-icon">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h10M4 18h6" /></svg>
            </div>
            <h2>A ledger you can filter</h2>
            <p class="muted">Narrow your expenses down by category or date range to find exactly what you are looking for.</p>
        </div>
        <div class="panel">
            <div class="landing-icon">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M5 20V10M12 20V4M19 20v-7" /></svg>
            </div>
            <h2>Your month at a glance</h2>
            <p class="muted">See your total spending, this month's total and a category breakdown right on your dashboard.</p>
        </div>
    </div>
</section>

<section class="landing-section">
    <div class="eyebrow">HOW IT WORKS</div>
    <h2 class="landing-title">Up and running in three steps.</h2>
    <div class="landing-grid">
        <div class="landing-step">
            <span class="landing-num">1</span>
            <h2>Create your account</h2>
            <p class="muted">Sign up with your name and email. Your expenses stay private to you.</p>
        </div>
        <div class="landing-step">
            <span class="landing-num">2</span>
            <h2>Log your expenses</h2>
            <p class="muted">Add each purchase as it happens, or catch up at the end of the day.</p>
        </div>
        <div class="landing-step">
            <span class="landing-num">3</span>
            <h2>Review and adjust</h2>
            <p class="muted">Check your dashboard to see where your money goes and plan the next month.</p>
        </div>
    </div>
</section>

<section class="landing-cta">
    <div>
        <h2>Small habits. Clearer choices.</h2>
        <p>Start tracking your spending today. It only takes a minute to set up.</p>
    </div>
    <div class="landing-actions">
        <a class="btn" href="register.php">Create an account</a>
        <a class="landing-cta-link" href="login.php">Log in</a>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
