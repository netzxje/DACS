<?php

namespace Tests\Feature;

use Facebook\WebDriver\Chrome\ChromeOptions;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use Facebook\WebDriver\WebDriverBy;
use Facebook\WebDriver\WebDriverExpectedCondition;
use PHPUnit\Framework\TestCase;

class LoginTest extends TestCase
{
    protected $driver;

    protected function setUp(): void
    {
        // Set up Chrome options for headless mode
        $options = new ChromeOptions();
        $options->addArguments(['--headless', '--no-sandbox', '--disable-dev-shm-usage']);

        // Create capabilities
        $capabilities = DesiredCapabilities::chrome();
        $capabilities->setCapability(ChromeOptions::CAPABILITY, $options);

        // Start WebDriver (assuming ChromeDriver is running on localhost:9515)
        $this->driver = RemoteWebDriver::create('http://localhost:9515', $capabilities);
    }

    protected function tearDown(): void
    {
        if ($this->driver) {
            $this->driver->quit();
        }
    }

    public function testLoginSuccess()
    {
        // Navigate to the login page
        $this->driver->get('http://localhost:8000/dang-nhap');

        // Wait for the page to load
        $this->driver->wait(10)->until(
            WebDriverExpectedCondition::presenceOfElementLocated(WebDriverBy::id('signInForm'))
        );

        // Fill in the username and password
        $usernameField = $this->driver->findElement(WebDriverBy::name('username'));
        $passwordField = $this->driver->findElement(WebDriverBy::name('password'));
        $loginButton = $this->driver->findElement(WebDriverBy::id('loginBtn'));

        $usernameField->sendKeys('testuser'); // Replace with actual test username
        $passwordField->sendKeys('testpass'); // Replace with actual test password

        // Submit the form
        $loginButton->click();

        // Wait for the AJAX response and check if redirected to home
        $this->driver->wait(10)->until(
            WebDriverExpectedCondition::urlContains('/home')
        );

        // Assert that we are on the home page
        $this->assertStringContains('/home', $this->driver->getCurrentURL());
    }

    public function testLoginFailure()
    {
        // Navigate to the login page
        $this->driver->get('http://localhost:8000/dang-nhap');

        // Wait for the page to load
        $this->driver->wait(10)->until(
            WebDriverExpectedCondition::presenceOfElementLocated(WebDriverBy::id('signInForm'))
        );

        // Fill in invalid username and password
        $usernameField = $this->driver->findElement(WebDriverBy::name('username'));
        $passwordField = $this->driver->findElement(WebDriverBy::name('password'));
        $loginButton = $this->driver->findElement(WebDriverBy::id('loginBtn'));

        $usernameField->sendKeys('invaliduser');
        $passwordField->sendKeys('invalidpass');

        // Submit the form
        $loginButton->click();

        // Wait for the error message
        $this->driver->wait(10)->until(
            WebDriverExpectedCondition::presenceOfElementLocated(WebDriverBy::id('result_login'))
        );

        // Assert that error message is displayed
        $errorMessage = $this->driver->findElement(WebDriverBy::id('result_login'))->getText();
        $this->assertNotEmpty($errorMessage);
    }
}
