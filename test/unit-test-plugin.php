<?php

class PluginTest extends TestCase
{
    public function test_plugin_installed() {
        activate_plugin( 'dt-family-groups/dt-family-groups.php' );

        $this->assertContains(
            'dt-family-groups/dt-family-groups.php',
            get_option( 'active_plugins' )
        );
    }
}
