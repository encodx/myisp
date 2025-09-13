<?php
use Phinx\Migration\AbstractMigration;

class AlterCustomersTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('customers');
        $table->renameColumn('zone_id', 'sub_zone_id');
        $table->update();
    }
}
