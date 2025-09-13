<?php require APPROOT . '/views/inc/header.php'; ?>
<div class="row mb-3">
    <div class="col-md-6">
        <h1>Support Tickets</h1>
    </div>
    <div class="col-md-6">
        <a href="<?php echo URLROOT; ?>/tickets/add" class="btn btn-primary pull-right">
            <i class="fa fa-pencil"></i> Add Ticket
        </a>
    </div>
</div>
<?php flash('ticket_message'); ?>
<table class="table table-striped">
    <thead>
        <tr>
            <th>Customer</th>
            <th>Subject</th>
            <th>Status</th>
            <th>Created At</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($data['tickets'] as $ticket) : ?>
            <tr>
                <td><?php echo $ticket->customer_name; ?></td>
                <td><?php echo $ticket->subject; ?></td>
                <td>
                    <div class="dropdown">
                        <button class="btn btn-<?php
                            switch ($ticket->status) {
                                case 'Open':
                                    echo 'danger';
                                    break;
                                case 'In Progress':
                                    echo 'warning';
                                    break;
                                case 'Closed':
                                    echo 'success';
                                    break;
                            }
                        ?> dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <?php echo $ticket->status; ?>
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                            <form action="<?php echo URLROOT; ?>/tickets/changeStatus/<?php echo $ticket->id; ?>/Open" method="post">
                                <button type="submit" class="dropdown-item">Open</button>
                            </form>
                            <form action="<?php echo URLROOT; ?>/tickets/changeStatus/<?php echo $ticket->id; ?>/In Progress" method="post">
                                <button type="submit" class="dropdown-item">In Progress</button>
                            </form>
                            <form action="<?php echo URLROOT; ?>/tickets/changeStatus/<?php echo $ticket->id; ?>/Closed" method="post">
                                <button type="submit" class="dropdown-item">Closed</button>
                            </form>
                        </div>
                    </div>
                </td>
                <td><?php echo $ticket->created_at; ?></td>
                <td>
                    <a href="<?php echo URLROOT; ?>/tickets/edit/<?php echo $ticket->id; ?>" class="btn btn-dark btn-sm">Edit</a>
                    <form class="pull-right" action="<?php echo URLROOT; ?>/tickets/delete/<?php echo $ticket->id; ?>" method="post">
                        <input type="submit" value="Delete" class="btn btn-danger btn-sm">
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require APPROOT . '/views/inc/footer.php'; ?>
<script>
    $('.dropdown-toggle').dropdown();
</script>
