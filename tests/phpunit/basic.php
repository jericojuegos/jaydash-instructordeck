<?php
namespace tests\jaydash_instructordeck;

class Basic_TestCase extends \WP_UnitTestCase {
  function test_plugin_function() {
    $this->assertTrue( function_exists( 'jaydash_instructordeck' ) );
  }
}
