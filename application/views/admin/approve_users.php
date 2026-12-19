<!DOCTYPE html>
<html>
<head>
    <title>Pending User Approvals</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f4f4f4; }
        table { border-collapse: collapse; width: 100%; background: white; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: left; }
        th { background: #007bff; color: white; }
        a.btn { padding: 6px 12px; background: green; color: white; text-decoration: none; border-radius: 5px; }
        .msg { color: green; font-weight: bold; }
        a.btn-danger { padding: 6px 12px; background: red; color: white; text-decoration: none; border-radius: 5px; }
        .msg { color: green; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Pending User Approvals</h2>
    <?php if($this->session->flashdata('approve_msg')): ?>
        <p class="msg"><?= $this->session->flashdata('approve_msg'); ?></p>
    <?php endif; ?>

    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Action</th>
        </tr>
        <?php if(!empty($pending_users)): ?>
            <?php foreach($pending_users as $u): ?>
                <tr>
                    <td><?= $u['name']; ?></td>
                    <td><?= $u['email']; ?></td>
                    <td><?= $u['phone']; ?></td>
                    <td><a class="btn" href="<?= base_url('auth/approve_user_account/'.$u['email']); ?>">Approve</a>
                        <a class="btn-danger" href="<?= base_url('auth/decline_user_account/'.$u['email']); ?>">Decline</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4">No pending users found.</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>
