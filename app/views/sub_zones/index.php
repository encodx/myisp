<?php require APPROOT . '/views/inc/header.php'; ?>
<div class="row mb-3">
    <div class="col-md-6">
        <h1>Sub Zones</h1>
    </div>
    <div class="col-md-6">
        <a href="<?php echo URLROOT; ?>/sub_zones/add" class="btn btn-primary pull-right">
            <i class="fa fa-pencil"></i> Add Sub Zone
        </a>
    </div>
</div>
<?php flash('sub_zone_message'); ?>
<table class="table table-striped">
    <thead>
        <tr>
            <th>Zone</th>
            <th>Sub Zone</th>
            <th>Created At</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($data['sub_zones'] as $subZone) : ?>
            <tr>
                <td><?php echo $subZone->zone_name; ?></td>
                <td><?php echo $subZone->name; ?></td>
                <td><?php echo $subZone->created_at; ?></td>
                <td>
                    <a href="<?php echo URLROOT; ?>/sub_zones/edit/<?php echo $subZone->id; ?>" class="btn btn-dark btn-sm">Edit</a>
                    <form class="pull-right" action="<?php echo URLROOT; ?>/sub_zones/delete/<?php echo $subZone->id; ?>" method="post">
                        <input type="submit" value="Delete" class="btn btn-danger btn-sm">
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require APPROOT . '/views/inc/footer.php'; ?>