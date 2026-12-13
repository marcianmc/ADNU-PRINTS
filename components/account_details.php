<?php

$accountId = (int) ($_SESSION['user_id'] ?? 0);

$accountStmt = $conn->prepare(
    "SELECT fullname, email, role FROM users WHERE id = ? LIMIT 1"
);

$accountStmt->bind_param("i", $accountId);
$accountStmt->execute();

$account = $accountStmt->get_result()->fetch_assoc();

$accountStmt->close();

if ($account):

    $accountName = htmlspecialchars(
        $account['fullname'], ENT_QUOTES, 'UTF-8'
    );

    $accountEmail = htmlspecialchars(
        $account['email'], ENT_QUOTES, 'UTF-8'
    );

    $accountRole = htmlspecialchars(
        ($account['role'] === 'admin' ? 'Administrator' : 'User'), ENT_QUOTES, 'UTF-8'
    );

    $accountInitial = htmlspecialchars(
        mb_strtoupper(mb_substr($account['fullname'], 0, 1)),
        ENT_QUOTES,
        'UTF-8'
    );
?>

<div style="padding:15px;margin:15px 0;
    border:1px solid rgba(255,255,255,.18);
    background:rgba(255,255,255,.08);
    border-radius:12px;color:#fff;overflow-wrap:anywhere;">

    <div style="display:flex;align-items:center;gap:10px;">

        <div style="width:40px;height:40px;
            flex-shrink:0;background:#2563eb;
            border-radius:50%;display:flex;
            align-items:center;justify-content:center;
            font-weight:bold;font-size:18px;">

            <?= $accountInitial ?>

        </div>

        <div>

            <div style="font-weight:700;font-size:14px;">
                <?= $accountName ?>
            </div>

            <div style="font-size:12px;opacity:.8;">
                <?= $accountRole ?>
            </div>

        </div>

    </div>

    <div style="font-size:11px;margin-top:10px;opacity:.85;">
        <?= $accountEmail ?>
    </div>

</div>

<?php endif; ?>
