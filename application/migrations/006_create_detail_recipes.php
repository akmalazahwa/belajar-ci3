<?php
class Migration_Create_patients extends CI_Migration {
    public function up()
    {
        $this->dbforge->add_field(array(
            'id' => array(
                'type' => 'BIGINT',
                'auto_increment' => TRUE
            ),
            'recipe_id' => array(
                'type' => 'BIGINT',
            ),
            'medicine_id' => array(
                'type' => 'BIGINT',
            ),
            'dosis' => array(
                'type' => 'VARCHAR',
                'constraint' => '100',
            ),
            'created_at' => array(
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP',
            ),
            'updated_at' => array(
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP',
            ),
        ));
        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->create_table('detail_recipes');
    }
    public function down()
    {
        $this->dbforge->drop_table('detail_recipes');
    }
}
?>