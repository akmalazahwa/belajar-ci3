<?php
class Migration_Create_doctors extends CI_Migration {
    public function up()
    {
        $this->dbforge->add_field(array(
            'id' => array(
                'type' => 'BIGINT',
                'auto_increment' => TRUE
            ),
            'nama' => array(
                'type' => 'VARCHAR',
                'constraint' => '100',
            ),
            'spesialisasi' => array(
                'type' => 'VARCHAR',
                'constraint' => '100',
            ),
            'nomor_telepon' => array(
                'type' => 'VARCHAR',
                'constraint' => '15',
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
        $this->dbforge->create_table('doctors');
    }

    public function down()
    {
        $this->dbforge->drop_table('doctors');
    }
}