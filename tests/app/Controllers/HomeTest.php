<?php

namespace App\Tests\Controllers;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

class HomeTest extends CIUnitTestCase
{
    // Enables HTTP route simulation
    use FeatureTestTrait; 

    public function testHomePage()
    {
        // Arrange & Act: Simulate visiting the homepage
        $result = $this->get('/');

        // Assert: Ensure the server returns a successful HTTP 200 OK status
        $result->assertStatus(200); 
    }
}