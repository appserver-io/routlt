<?php

/**
 * AppserverIo\Routlt\Description\ActionDescriptorTest
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is available through the world-wide-web at this URL:
 * http://opensource.org/licenses/osl-3.0.php
 *
 * PHP version 5
 *
 * @author    Tim Wagner <tw@techdivision.com>
 * @copyright 2015 TechDivision GmbH <info@techdivision.com>
 * @license   http://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 * @link      http://github.com/appserver-io/routlt
 * @link      http://www.appserver.io
 */

namespace AppserverIo\Routlt\Description;

use AppserverIo\Http\HttpProtocol;
use AppserverIo\Routlt\Annotations as RLT;
use AppserverIo\Lang\Reflection\ReflectionClass;

/**
 * Test implementation for the ActionDescriptor implementation.
 *
 * @author    Tim Wagner <tw@techdivision.com>
 * @copyright 2015 TechDivision GmbH <info@techdivision.com>
 * @license   http://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 * @link      http://github.com/appserver-io/routlt
 * @link      http://www.appserver.io
 */
class ActionDescriptorTest extends \PHPUnit\Framework\TestCase
{

    /**
     * The action descriptor instance to test.
     *
     * @var \AppserverIo\Routlt\Description\ActionDescriptor
     */
    protected $descriptor;

    /**
     * Initializes the base action to test.
     *
     * @return void
     */
    public function setUp(): void
    {
        $this->descriptor = new ActionDescriptor();
    }

    /**
     * Tests if the deployment initialization from a reflection method works as expected.
     *
     * @return void
     */
    public function testFromReflectionMethod()
    {

        // create a reflection class and load the reflection method
        $reflectionClass = new ReflectionClass(__CLASS__);
        $reflectionMethod = $reflectionClass->getMethod('nonameAction');

        // initialize the descriptor instance
        $this->descriptor->fromReflectionMethod($reflectionMethod);

        // check the name parsed from the reflection method
        $this->assertSame('/test', $this->descriptor->getName());
    }

    /**
     * Tests if the deployment initialization from a reflection method works as expected.
     *
     * @return void
     */
    public function testFromReflectionMethodWithAnnotationWithoutNameAttribute()
    {

        // create a reflection class and load the reflection method
        $reflectionClass = new ReflectionClass(__CLASS__);
        $reflectionMethod = $reflectionClass->getMethod('someAction');

        // initialize the descriptor instance
        $this->descriptor->fromReflectionMethod($reflectionMethod);

        // check the name parsed from the reflection method
        $this->assertSame('/some', $this->descriptor->getName());
    }

    /**
     * Test the fromDeploymentDescriptor() method with is actually not implemented.
     *
     * @return void
     */
    public function testFromDeploymentDescriptor()
    {
        $this->assertNull($this->descriptor->fromDeploymentDescriptor(new \SimpleXMLElement('<root/>')));
    }

    /**
     * Check that the merge() method works as expected.
     *
     * @return void
     */
    public function testMerge()
    {

        // create a reflection class and load the reflection method
        $reflectionClass = new ReflectionClass(__CLASS__);
        $reflectionMethod = $reflectionClass->getMethod('nonameAction');

        // initialize the descriptor instance
        $this->descriptor->fromReflectionMethod($reflectionMethod);

        $descriptor = new ActionDescriptor();
        $descriptor->setMethodName('nonameAction');
        $descriptor->setName($newName = '/anotherTest');

        // merge the descriptors
        $this->descriptor->merge($descriptor);

        // check the method name and that the name has been overwritten
        $this->assertSame('nonameAction', $this->descriptor->getMethodName());
        $this->assertSame($newName, $this->descriptor->getName());
        $this->assertEquals(array(HttpProtocol::METHOD_POST), $this->descriptor->getRequestMethods());
    }

    /**
     * Check that the merge() method with descriptor containing an other
     * method name throws an Exception.
     *
     * @return void
     */
    public function testMergeWithNotMatchingDescriptor()
    {
        $this->expectException(\AppserverIo\Routlt\Description\DescriptorException::class);
        // create a reflection class and load the reflection method
        $reflectionClass = new ReflectionClass(__CLASS__);
        $reflectionMethod = $reflectionClass->getMethod('nonameAction');

        // initialize the descriptor instance
        $this->descriptor->fromReflectionMethod($reflectionMethod);

        $descriptor = new ActionDescriptor();
        $descriptor->setMethodName('otherNameAction');

        // merge the descriptors
        $this->descriptor->merge($descriptor);
    }

    /**
     * @RLT\Action(name="/test")
     * @RLT\Post
     */
    public function nonameAction()
    {
        // dummy method with a @Action annotation
    }

    /**
     * @RLT\Action
     */
    public function someAction()
    {
        // dummy method with a @Action annotation
    }
}
