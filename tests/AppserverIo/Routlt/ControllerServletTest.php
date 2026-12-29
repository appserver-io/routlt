<?php

/**
 * AppserverIo\Routlt\ControllerServletTest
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

namespace AppserverIo\Routlt;

use AppserverIo\Http\HttpProtocol;
use AppserverIo\Psr\Di\ProviderInterface;
use AppserverIo\Routlt\Description\PathDescriptor;
use AppserverIo\Routlt\Description\ResultDescriptor;

/**
 * This is test implementation for the controller servlet implementation.
 *
 * @author    Tim Wagner <tw@techdivision.com>
 * @copyright 2015 TechDivision GmbH <info@techdivision.com>
 * @license   http://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 * @link      http://github.com/appserver-io/routlt
 * @link      http://www.appserver.io
 */
class ControllerServletTest extends \PHPUnit\Framework\TestCase
{

    /**
     * This tests the service() method with a request, prepared with a path info.
     *
     * @return void
     */
    public function testServiceWithPathInfo()
    {

        // initialize the array with the methods to mock
        $methods = array('getProvider', 'getRoutes', 'getActionMappingsForServletRequest');

        // initialize the controller with mocked methods
        $controller = $this->getMockBuilder('AppserverIo\Routlt\ControllerServlet')->onlyMethods($methods)->addMethods(array('getSessionManager'))->getMock();

        // create a mock servlet request instance
        $servletRequest = $this->getMockBuilder('AppserverIo\Psr\Servlet\Http\HttpServletRequestInterface')->getMock();
        $servletRequest->expects($this->once())
            ->method('getPathInfo')
            ->will($this->returnValue('/test'));

        // create a mock servlet response instance
        $servletResponse = $this->getMockBuilder('AppserverIo\Psr\Servlet\Http\HttpServletResponseInterface')->getMock();

        // create a mock result
        $result = $this->getMockBuilder('AppserverIo\Routlt\Results\JsonResult')
            ->disableOriginalConstructor()
            ->getMock();

        // mock some methods
        $result->expects($this->once())
            ->method('process')
            ->with($servletRequest, $servletResponse);
        $result->expects($this->once())
            ->method('getDescriptor')
            ->willReturn(new ResultDescriptor());

        // create a mock action instance
        $action = $this->getMockBuilder('AppserverIo\Routlt\BaseAction')
            ->disableOriginalConstructor()
            ->getMock();

        // mock some methods
        $action->expects($this->once())
            ->method('perform')
            ->will($this->returnValue(ActionInterface::SUCCESS));
        $action->expects($this->once())
            ->method('findResult')
            ->with(ActionInterface::SUCCESS)
            ->will($this->returnValue($result));
        $action->expects($this->once())
            ->method('getDescriptor')
            ->willReturn(new PathDescriptor());

        // create two mock action mappings
        $actionMappingInterface = 'AppserverIo\Routlt\ActionMappingInterface';
        $actionMapping = $this->getMockBuilder($actionMappingInterface)->onlyMethods(get_class_methods($actionMappingInterface))->getMock();
        $actionMapping->expects($this->once())->method('match')->willReturn(true);
        $actionMapping->expects($this->once())->method('getControllerName')->willReturn('/test');
        $actionMapping->expects($this->once())->method('getMethodName')->willReturn(null);
        $actionMapping->expects($this->once())->method('getRequestParameters')->willReturn(array());

        // create an array with available routes
        $routes = array('/test' => $action);
        $actionMappings = array('/test' => $actionMapping);

        // create a mock provider
        $provider = $this->getMockBuilder($providerInterface = 'AppserverIo\Psr\Di\ProviderInterface')
            ->onlyMethods(get_class_methods($providerInterface))
            ->getMock();

        // mock some methods
        $provider->expects($this->exactly(2))
            ->method('injectDependencies')
            ->willReturn(null);

        // assert that the array with the routes will be loaded
        $controller->expects($this->once())
            ->method('getRoutes')
            ->will($this->returnValue($routes));
        $controller->expects($this->once())
            ->method('getActionMappingsForServletRequest')
            ->will($this->returnValue($actionMappings));
        $controller->expects($this->once())
            ->method('getProvider')
            ->willReturn($provider);

        // invoke the method we want to test
        $controller->service($servletRequest, $servletResponse);
    }

    /**
     * This tests the service() method with a request without any path info.
     *
     * @return void
     */
    public function testServiceWithoutPathInfo()
    {

        // initialize the array with the methods to mock
        $methods = array('getProvider', 'getRoutes', 'getActionMappingsForServletRequest');

        // initialize the controller with mocked methods
        $controller = $this->getMockBuilder('AppserverIo\Routlt\ControllerServlet')->onlyMethods($methods)->addMethods(array('getSessionManager'))->getMock();

        // create a mock servlet request + response instance
        $servletRequest = $this->getMockBuilder('AppserverIo\Psr\Servlet\Http\HttpServletRequestInterface')->getMock();
        $servletResponse = $this->getMockBuilder('AppserverIo\Psr\Servlet\Http\HttpServletResponseInterface')->getMock();

        // create a mock action instance
        $action = $this->getMockBuilder('AppserverIo\Routlt\BaseAction')
            ->disableOriginalConstructor()
            ->getMock();
        $action->expects($this->once())
            ->method('getDescriptor')
            ->willReturn(new PathDescriptor());

        // create two mock action mappings
        $actionMappingInterface = 'AppserverIo\Routlt\ActionMappingInterface';
        $actionMapping = $this->getMockBuilder($actionMappingInterface)->onlyMethods(get_class_methods($actionMappingInterface))->getMock();
        $actionMapping->expects($this->once())->method('match')->willReturn(true);
        $actionMapping->expects($this->once())->method('getControllerName')->willReturn('/index');
        $actionMapping->expects($this->once())->method('getMethodName')->willReturn('/indexAction');
        $actionMapping->expects($this->once())->method('getRequestParameters')->willReturn(array());

        // create an array with available routes
        $routes = array('/index' => $action);
        $actionMappings = array('/index' => $actionMapping);

        // create a mock provider
        $provider = $this->getMockBuilder($providerInterface = 'AppserverIo\Psr\Di\ProviderInterface')
            ->onlyMethods(get_class_methods($providerInterface))
            ->getMock();

        // mock some methods
        $provider->expects($this->once())
            ->method('injectDependencies')
            ->willReturn(null);

        // assert that the array with the routes will be loaded
        $controller->expects($this->once())
            ->method('getActionMappingsForServletRequest')
            ->will($this->returnValue($actionMappings));
        $controller->expects($this->once())
            ->method('getRoutes')
            ->will($this->returnValue($routes));
        $controller->expects($this->once())
            ->method('getProvider')
            ->willReturn($provider);

        // invoke the method we want to test
        $controller->service($servletRequest, $servletResponse);
    }

    /**
     * This tests the initRoutes() method.
     *
     * @return void
     */
    public function testInitRoutes()
    {

        // create an action descriptor
        $actionDescriptor = $this->getMockBuilder('AppserverIo\Routlt\Description\ActionDescriptorInterface')
            ->onlyMethods(get_class_methods('AppserverIo\Routlt\Description\ActionDescriptorInterface'))
            ->getMock();

        // mock the methods
        $actionDescriptor->expects($this->exactly(2))
                         ->method('getRestrictions')
                         ->willReturn(array());
        $actionDescriptor->expects($this->exactly(2))
                         ->method('getDefaults')
                         ->willReturn(array());

        // create an result descriptor
        $mockResultConfigurationDescriptor = $this->getMockBuilder('AppserverIo\Routlt\Description\ResultConfigurationDescriptorInterface')
            ->onlyMethods(get_class_methods('AppserverIo\Routlt\Description\ResultConfigurationDescriptorInterface'))
            ->getMock();

        // mock the action
        $actionInterface = 'AppserverIo\Routlt\ActionInterface';
        $action = $this->getMockBuilder($actionInterface)->onlyMethods(get_class_methods($actionInterface))->getMock();

        // mock the result
        $resultInterface = 'AppserverIo\Routlt\Results\ResultInterface';
        $result = $this->getMockBuilder($resultInterface)->onlyMethods(get_class_methods($resultInterface))->getMock();

        // create a mock instance of the servlet manager instance
        $servletManagerInterface = 'AppserverIo\Routlt\Mock\MockServletContextInterface';
        $servletManager = $this->getMockBuilder($servletManagerInterface)->onlyMethods(get_class_methods($servletManagerInterface))->getMock();
        $servletManager->expects($this->once())
            ->method('registerReferences');

        // initialize a path descriptor mock instance
        $pathDescriptorInterface = 'AppserverIo\Routlt\Description\PathDescriptorInterface';
        $pathDescriptor = $this->getMockBuilder($pathDescriptorInterface)->onlyMethods(get_class_methods($pathDescriptorInterface))->getMock();
        $pathDescriptor->expects($this->once())
            ->method('getName')
            ->will($this->returnValue('DummyAction'));
        $pathDescriptor->expects($this->once())
            ->method('getActions')
            ->will($this->returnValue(array(HttpProtocol::METHOD_GET => array($actionDescriptor))));
        $pathDescriptor->expects($this->once())
            ->method('getResults')
            ->will($this->returnValue(array($mockResultConfigurationDescriptor)));

        // add it to the array with return values
        $objectDescriptors = array($pathDescriptor);

        // create a mock instance of the object manager interface
        $objectManagerInterface = 'AppserverIo\Psr\Di\ObjectManagerInterface';
        $objectManager = $this->getMockBuilder($objectManagerInterface)->onlyMethods(get_class_methods($objectManagerInterface))->getMock();
        $objectManager->expects($this->once())
            ->method('getObjectDescriptors')
            ->will($this->returnValue($objectDescriptors));

        // initialize the controller with mocked methods
        $controller = $this->getMockBuilder('AppserverIo\Routlt\ControllerServlet')->onlyMethods(array('getObjectManager', 'getServletContext', 'initActionInstance', 'initResultInstance'))->getMock();

        // mock object + servlet manager
        $controller->expects($this->once())
            ->method('initActionInstance')
            ->will($this->returnValue($action));
        $controller->expects($this->once())
            ->method('initResultInstance')
            ->will($this->returnValue($result));
        $controller->expects($this->once())
            ->method('getObjectManager')
            ->will($this->returnValue($objectManager));
        $controller->expects($this->once())
            ->method('getServletContext')
            ->will($this->returnValue($servletManager));

        // initialize the servlet configuration
        $servletConfig = $this->getMockBuilder('AppserverIo\Psr\Servlet\ServletConfigInterface')->getMock();
        $servletConfig->expects($this->exactly(1))
            ->method('getWebappPath')
            ->will($this->returnValue(__DIR__));

        // invoke the method we want to test
        $controller->init($servletConfig);

        // check the array of routes
        $this->assertEquals(array('DummyAction' => $action), $controller->getRoutes());
    }

    /**
     * This tests the initRoutes() method.
     *
     * @return void
     */
    public function testInitRoutesWithServletContextAwareAction()
    {

        // mock the action
        $servletContextAwareInterface = 'AppserverIo\Routlt\Util\ServletContextAware';
        $action = $this->getMockBuilder($servletContextAwareInterface)->onlyMethods(get_class_methods($servletContextAwareInterface))->getMock();

        // create a mock instance of the servlet manager instance
        $servletManagerInterface = 'AppserverIo\Routlt\Mock\MockServletContextInterface';
        $servletManager = $this->getMockBuilder($servletManagerInterface)->onlyMethods(get_class_methods($servletManagerInterface))->getMock();
        $servletManager->expects($this->once())
            ->method('registerReferences');

        // initialize a path descriptor mock instance
        $pathDescriptorInterface = 'AppserverIo\Routlt\Description\PathDescriptorInterface';
        $pathDescriptor = $this->getMockBuilder($pathDescriptorInterface)->onlyMethods(get_class_methods($pathDescriptorInterface))->getMock();
        $pathDescriptor->expects($this->once())
            ->method('getName')
            ->will($this->returnValue('DummyAction'));
        $pathDescriptor->expects($this->once())
            ->method('getActions')
            ->will($this->returnValue(array()));
        $pathDescriptor->expects($this->once())
            ->method('getResults')
            ->willReturn(array());

        // add it to the array with return values
        $objectDescriptors = array($pathDescriptor);

        // create a mock instance of the object manager interface
        $objectManagerInterface = 'AppserverIo\Psr\Di\ObjectManagerInterface';
        $objectManager = $this->getMockBuilder($objectManagerInterface)->onlyMethods(get_class_methods($objectManagerInterface))->getMock();
        $objectManager->expects($this->once())
            ->method('getObjectDescriptors')
            ->will($this->returnValue($objectDescriptors));

        // initialize the controller with mocked methods
        $controller = $this->getMockBuilder('AppserverIo\Routlt\ControllerServlet')->onlyMethods(array('getObjectManager', 'getServletContext', 'initActionInstance', 'initResultInstance'))->getMock();

        // mock object + servlet manager
        $controller->expects($this->once())
            ->method('initActionInstance')
            ->will($this->returnValue($action));
        $controller->expects($this->once())
            ->method('getObjectManager')
            ->will($this->returnValue($objectManager));
        $controller->expects($this->once())
            ->method('getServletContext')
            ->will($this->returnValue($servletManager));

        // initialize the servlet configuration
        $servletConfig = $this->getMockBuilder('AppserverIo\Psr\Servlet\ServletConfigInterface')->getMock();
        $servletConfig->expects($this->exactly(1))
            ->method('getWebappPath')
            ->will($this->returnValue(__DIR__));

        // invoke the method we want to test
        $controller->init($servletConfig);

        // check the array of routes
        $this->assertEquals(array('DummyAction' => $action), $controller->getRoutes());
    }

    /**
     * This tests the checkGeneralActionAvailability() method.
     *
     * @return void
     */
    public function testCheckGeneralActionAvailability()
    {

        // create a mock action mapping
        $actionMappingInterface = 'AppserverIo\Routlt\ActionMappingInterface';
        $actionMapping1 = $this->getMockBuilder($actionMappingInterface)->onlyMethods(get_class_methods($actionMappingInterface))->getMock();
        $actionMapping2 = $this->getMockBuilder($actionMappingInterface)->onlyMethods(get_class_methods($actionMappingInterface))->getMock();

        // prepare some mock mappings
        $actionMappings = array(
            HttpProtocol::METHOD_GET => array(
                '/tests' => $actionMapping1
            ),
            HttpProtocol::METHOD_POST => array(
                '/test2' => $actionMapping2
            )
        );

        // initialize the controller with mocked methods
        $controller = $this->getMockBuilder('AppserverIo\Routlt\ControllerServlet')->onlyMethods(array('getActionMappings'))->getMock();

        // mock object + servlet manager
        $controller->expects($this->exactly(4))
            ->method('getActionMappings')
            ->will($this->returnValue($actionMappings));

        // some positives
        $this->assertTrue($controller->checkGeneralActionAvailability('/tests'));
        $this->assertTrue($controller->checkGeneralActionAvailability('/test2'));
        $this->assertTrue($controller->checkGeneralActionAvailability('/tests/1/resource/2'));

        // and some negative tests
        $this->assertFalse($controller->checkGeneralActionAvailability('/notests/1'));
    }

    /**
     * This tests the service() method with a request without any registered routes.
     *
     * @return void
     */
    public function testServiceWithModuleExceptionExpected()
    {
        $this->expectException(\AppserverIo\Psr\Servlet\ServletException::class);
        // initialize the array with the methods to mock
        $methods = array('getProvider', 'getRoutes');

        // initialize the controller with mocked methods
        $controller = $this->getMockBuilder('AppserverIo\Routlt\ControllerServlet')->onlyMethods($methods)->addMethods(array('getSessionManager'))->getMock();

        // create a mock servlet request + response instance
        $servletRequest = $this->getMockBuilder('AppserverIo\Psr\Servlet\Http\HttpServletRequestInterface')->getMock();
        $servletResponse = $this->getMockBuilder('AppserverIo\Psr\Servlet\Http\HttpServletResponseInterface')->getMock();

        // create an array with available routes
        $routes = array();

        // assert that the array with the routes will be loaded
        $controller->expects($this->once())
            ->method('getRoutes')
            ->will($this->returnValue($routes));

        // invoke the method we want to test
        $controller->service($servletRequest, $servletResponse);
    }

    /**
     * This tests the init method with mocked servlet configuration.
     *
     * @return void
     */
    public function testInit()
    {

        // initialize the controller with mocked methods
        $controller = $this->getMockBuilder('AppserverIo\Routlt\ControllerServlet')->onlyMethods(array('getRoutes', 'initRoutes', 'initConfiguration'))->getMock();

        // initialize the servlet configuration
        $servletConfig = $this->getMockBuilder('AppserverIo\Psr\Servlet\ServletConfigInterface')->getMock();

        // assert that the array with the routes will be loaded
        $controller->expects($this->once())
            ->method('initConfiguration');
        $controller->expects($this->once())
            ->method('initRoutes');

        // invoke the method we want to test
        $controller->init($servletConfig);
    }

    /**
     * This tests the init method with mocked servlet configuration.
     *
     * @return void
     */
    public function testInitWithRealData()
    {

        // create a mock instance of the object manager interface
        $objectManagerInterface = 'AppserverIo\Psr\Di\ObjectManagerInterface';
        $objectManager = $this->getMockBuilder($objectManagerInterface)->onlyMethods(get_class_methods($objectManagerInterface))->getMock();
        $objectManager->expects($this->once())
            ->method('getObjectDescriptors')
            ->will($this->returnValue(array()));

        // create a mock instance of the servlet manager instance
        $servletManagerInterface = 'AppserverIo\Routlt\Mock\MockServletContextInterface';
        $servletManager = $this->getMockBuilder($servletManagerInterface)->onlyMethods(get_class_methods($servletManagerInterface))->getMock();
        $servletManager->expects($this->once())
            ->method('addInitParameter')
            ->with('property.key', 'property-value');

        // initialize the controller with mocked methods
        $controller = $this->getMockBuilder('AppserverIo\Routlt\ControllerServlet')->onlyMethods(array('getInitParameter', 'getObjectManager', 'getServletContext'))->addMethods(array('getWebappPath'))->getMock();

        // mock the configuration file name
        $initParameters = array(
            array(ControllerServlet::INIT_PARAMETER_ROUTLT_CONFIGURATION_FILE, '/WEB-INF/routlt.properties'),
            array(ControllerServlet::INIT_PARAMETER_ACTION_NAMESPACE, '/AppserverIo/Routlt/Actions')
        );
        $controller->expects($this->exactly(2))
            ->method('getInitParameter')
            ->willReturnCallback(function ($argument) use (&$initParameters) {
                list ($expected, $result) = array_shift($initParameters);
                $this->assertEquals($expected, $argument);
                return $result;
            });
        $controller->expects($this->once())
            ->method('getObjectManager')
            ->will($this->returnValue($objectManager));
        $controller->expects($this->once())
            ->method('getServletContext')
            ->will($this->returnValue($servletManager));

        // initialize the servlet configuration
        $servletConfig = $this->getMockBuilder('AppserverIo\Psr\Servlet\ServletConfigInterface')->getMock();
        $servletConfig->expects($this->once())
            ->method('getWebappPath')
            ->will($this->returnValue(__DIR__));

        // invoke the method we want to test
        $controller->init($servletConfig);
    }

    /**
     * This tests that a dispatched request stop request processing.
     *
     * @return void
     */
    public function testIsDispatchedWithPathInfo()
    {

        // initialize the array with the methods to mock
        $methods = array('getProvider', 'getRoutes', 'getActionMappingsForServletRequest');

        // initialize the controller with mocked methods
        $controller = $this->getMockBuilder('AppserverIo\Routlt\ControllerServlet')->onlyMethods($methods)->addMethods(array('getSessionManager'))->getMock();

        // create a mock servlet request + response instance
        $servletRequest = $this->getMockBuilder('AppserverIo\Psr\Servlet\Http\HttpServletRequestInterface')->getMock();
        $servletRequest->expects($this->once())
            ->method('getPathInfo')
            ->will($this->returnValue('/test'));
        $servletRequest->expects($this->once())
            ->method('isDispatched')
            ->will($this->returnValue(true));

        // create a mock servlet response instance
        $servletResponse = $this->getMockBuilder('AppserverIo\Psr\Servlet\Http\HttpServletResponseInterface')->getMock();

        // create a mock action instance
        $action = $this->getMockBuilder('AppserverIo\Routlt\BaseAction')
            ->disableOriginalConstructor()
            ->getMock();
        $action->expects($this->once())
            ->method('getDescriptor')
            ->willReturn(new PathDescriptor());

        // create a mock action mapping
        $actionMappingInterface = 'AppserverIo\Routlt\ActionMappingInterface';
        $actionMapping = $this->getMockBuilder($actionMappingInterface)->onlyMethods(get_class_methods($actionMappingInterface))->getMock();
        $actionMapping->expects($this->once())->method('match')->willReturn(true);
        $actionMapping->expects($this->once())->method('getControllerName')->willReturn('/test');
        $actionMapping->expects($this->once())->method('getMethodName')->willReturn('/index');
        $actionMapping->expects($this->once())->method('getRequestParameters')->willReturn(array());

        // create an array with available routes
        $routes = array('/test' => $action);
        $actionMappings = array('/test' => $actionMapping);

        // create a mock provider
        $provider = $this->getMockBuilder($providerInterface = 'AppserverIo\Psr\Di\ProviderInterface')
            ->onlyMethods(get_class_methods($providerInterface))
            ->getMock();

        // mock some methods
        $provider->expects($this->once())
            ->method('injectDependencies')
            ->willReturn(null);

        // assert that the array with the routes will be loaded
        $controller->expects($this->once())
            ->method('getActionMappingsForServletRequest')
            ->will($this->returnValue($actionMappings));
        $controller->expects($this->once())
            ->method('getRoutes')
            ->will($this->returnValue($routes));
        $controller->expects($this->once())
            ->method('getProvider')
            ->willReturn($provider);

        // invoke the method we want to test
        $controller->service($servletRequest, $servletResponse);
    }

    /**
     * This tests that a not dispatched request stop request processing.
     *
     * @return void
     */
    public function testIsNotDispatchedWith405()
    {
        $this->expectException(\AppserverIo\Psr\Servlet\ServletException::class);
        $this->expectExceptionCode(405);
        // initialize the array with the methods to mock
        $methods = array('getProvider', 'getRoutes', 'getActionMappings');

        // initialize the controller with mocked methods
        $controller = $this->getMockBuilder('AppserverIo\Routlt\ControllerServlet')->onlyMethods($methods)->addMethods(array('getSessionManager'))->getMock();

        // create a mock servlet request + response instance
        $servletRequest = $this->getMockBuilder('AppserverIo\Psr\Servlet\Http\HttpServletRequestInterface')->getMock();
        $servletRequest->expects($this->once())
            ->method('getPathInfo')
            ->will($this->returnValue('/tests/2'));
        $servletRequest->expects($this->exactly(2))
            ->method('getMethod')
            ->will($this->returnValue(HttpProtocol::METHOD_GET));

        // create a mock servlet response instance
        $servletResponse = $this->getMockBuilder('AppserverIo\Psr\Servlet\Http\HttpServletResponseInterface')->getMock();

        // create a mock action instance
        $action = $this->getMockBuilder('AppserverIo\Routlt\BaseAction')
            ->disableOriginalConstructor()
            ->getMock();

        // create two mock action mappings
        $actionMappingInterface = 'AppserverIo\Routlt\ActionMappingInterface';
        $actionMapping1 = $this->getMockBuilder($actionMappingInterface)->onlyMethods(get_class_methods($actionMappingInterface))->getMock();
        $actionMapping2 = $this->getMockBuilder($actionMappingInterface)->onlyMethods(get_class_methods($actionMappingInterface))->getMock();

        // create an array with available routes
        $routes = array('/tests' => $action);

        // prepare some mock mappings
        $actionMappings = array(
            HttpProtocol::METHOD_POST => array(
                '/tests' => $actionMapping1
            ),
            HttpProtocol::METHOD_GET => array(
                '/test2' => $actionMapping2
            )
        );

        // create a mock provider
        $provider = $this->getMockBuilder($providerInterface = 'AppserverIo\Psr\Di\ProviderInterface')
            ->onlyMethods(get_class_methods($providerInterface))
            ->getMock();

        // assert that the array with the routes will be loaded
        $controller->expects($this->exactly(2))
            ->method('getActionMappings')
            ->will($this->returnValue($actionMappings));
        $controller->expects($this->once())
            ->method('getRoutes')
            ->will($this->returnValue($routes));
        $controller->expects($this->once())
            ->method('getProvider')
            ->willReturn($provider);

        // invoke the method we want to test
        $controller->service($servletRequest, $servletResponse);
    }

    /**
     * This tests that a not dispatched request stop request processing.
     *
     * @return void
     */
    public function testIsNotDispatchedWith404()
    {
        $this->expectException(\AppserverIo\Psr\Servlet\ServletException::class);
        $this->expectExceptionCode(404);
        // initialize the array with the methods to mock
        $methods = array('getProvider', 'getRoutes', 'getActionMappings');

        // initialize the controller with mocked methods
        $controller = $this->getMockBuilder('AppserverIo\Routlt\ControllerServlet')->onlyMethods($methods)->addMethods(array('getSessionManager'))->getMock();

        // create a mock servlet request + response instance
        $servletRequest = $this->getMockBuilder('AppserverIo\Psr\Servlet\Http\HttpServletRequestInterface')->getMock();
        $servletRequest->expects($this->once())
            ->method('getPathInfo')
            ->will($this->returnValue('/test'));
        $servletRequest->expects($this->once())
            ->method('getMethod')
            ->will($this->returnValue(HttpProtocol::METHOD_GET));

        // create a mock servlet response instance
        $servletResponse = $this->getMockBuilder('AppserverIo\Psr\Servlet\Http\HttpServletResponseInterface')->getMock();

        // create a mock action instance
        $action = $this->getMockBuilder('AppserverIo\Routlt\BaseAction')
            ->disableOriginalConstructor()
            ->getMock();

        // create two mock action mappings
        $actionMappingInterface = 'AppserverIo\Routlt\ActionMappingInterface';
        $actionMapping1 = $this->getMockBuilder($actionMappingInterface)->onlyMethods(get_class_methods($actionMappingInterface))->getMock();
        $actionMapping2 = $this->getMockBuilder($actionMappingInterface)->onlyMethods(get_class_methods($actionMappingInterface))->getMock();

        // create an array with available routes
        $routes = array('/tests' => $action);
        // prepare some mock mappings
        $actionMappings = array(
            HttpProtocol::METHOD_POST => array(
                '/tests' => $actionMapping1
            ),
            HttpProtocol::METHOD_GET => array(
                '/test2' => $actionMapping2
            )
        );

        // create a mock provider
        $provider = $this->getMockBuilder($providerInterface = 'AppserverIo\Psr\Di\ProviderInterface')
            ->onlyMethods(get_class_methods($providerInterface))
            ->getMock();

        // assert that the array with the routes will be loaded
        $controller->expects($this->exactly(2))
            ->method('getActionMappings')
            ->will($this->returnValue($actionMappings));
        $controller->expects($this->once())
            ->method('getRoutes')
            ->will($this->returnValue($routes));
        $controller->expects($this->once())
            ->method('getProvider')
            ->willReturn($provider);

        // invoke the method we want to test
        $controller->service($servletRequest, $servletResponse);
    }

    /**
     * Test the getProvider() method.
     *
     * This test needs a real Request instance, because the interface
     * doesn't implement the getContext() method.
     *
     * @return void
     */
    public function testGetProvider()
    {

        // mock a DI provider
        $providerInterface = 'AppserverIo\Psr\Di\ProviderInterface';
        $provider = $this->getMockBuilder($providerInterface)->onlyMethods(get_class_methods($providerInterface))->getMock();

        // create a mock context instance
        $applicationInterface = 'AppserverIo\Routlt\Mock\MockApplicationInterface';
        $application = $this->getMockBuilder($applicationInterface)->onlyMethods(get_class_methods($applicationInterface))->getMock();

        // mock the methods
        $application->expects($this->once())
            ->method('search')
            ->with(ProviderInterface::IDENTIFIER)
            ->willReturn($provider);

        // initialize the controller with mocked methods
        $controller = $this->getMockBuilder('AppserverIo\Routlt\ControllerServlet')->onlyMethods(array('getNamingDirectory'))->getMock();
        $controller->expects($this->once())
            ->method('getNamingDirectory')
            ->willReturn($application);

        // check the session manager instance
        $this->assertInstanceOf('AppserverIo\Psr\Di\ProviderInterface', $controller->getProvider());
    }

    /**
     * Test the getObjectManager() method.
     *
     * @return void
     */
    public function testGetObjectManager()
    {

        // create a mock context instance
        $context = $this->getMockBuilder('AppserverIo\Psr\Naming\NamingDirectoryInterface')
            ->onlyMethods(get_class_methods('AppserverIo\Psr\Naming\NamingDirectoryInterface'))
            ->getMock();

        // mock the methods
        $context->expects($this->any())
            ->method('search')
            ->with('ObjectManagerInterface')
            ->will($this->returnValue($result = new \stdClass()));

        // initialize the controller with mocked methods
        $controller = $this->getMockBuilder('AppserverIo\Routlt\ControllerServlet')->onlyMethods(array('getNamingDirectory'))->getMock();

        // mock the methods
        $controller->expects($this->once())
            ->method('getNamingDirectory')
            ->will($this->returnValue($context));

        // check the session manager instance
        $this->assertEquals($result, $controller->getObjectManager());
    }

    /**
     * Test the getNamingDirectory() method.
     *
     * @return void
     */
    public function testGetNamingDirectory()
    {

        // mock the application
        $application = $this->getMockBuilder('AppserverIo\Psr\Application\ApplicationInterface')
            ->onlyMethods(get_class_methods('AppserverIo\Psr\Application\ApplicationInterface'))
            ->getMock();

         // mock a servlet manager
        $servletManager = $this->getMockBuilder('AppserverIo\Routlt\Mock\MockServletContextInterface')
            ->onlyMethods(get_class_methods('AppserverIo\Routlt\Mock\MockServletContextInterface'))
            ->getMock();

        // mock the methods
        $servletManager->expects($this->once())
            ->method('getApplication')
            ->willReturn($application);

        // initialize the controller with mocked methods
        $controller = $this->getMockBuilder('AppserverIo\Routlt\ControllerServlet')->onlyMethods(array('getServletContext'))->getMock();

        // mock the methods
        $controller->expects($this->once())
            ->method('getServletContext')
            ->will($this->returnValue($servletManager));

        // check the session manager instance
        $this->assertEquals($application, $controller->getNamingDirectory());
    }

    /**
     * Test the addPathDescriptor() + getPathDescriptors() methods.
     *
     * @return void
     */
    public function testAddGetPathDescriptors()
    {

        // mock a path descriptor
        $pathDescriptor = $this->getMockBuilder('AppserverIo\Routlt\Description\PathDescriptorInterface')
            ->onlyMethods(get_class_methods('AppserverIo\Routlt\Description\PathDescriptorInterface'))
            ->getMock();

        // initialize the controller
        $controller = new ControllerServlet();

        // add a path descriptor
        $controller->addPathDescriptor($pathDescriptor);

        // count the number of path descriptors and check the path descriptor itself
        $this->assertCount(1, $pathDescriptors = $controller->getPathDescriptors());
        $this->assertSame($pathDescriptor, array_pop($pathDescriptors));
    }

    /**
     * Test if the getActionMappingsForServletRequest() returns the action mappings for
     * the given request method.
     *
     * @return void
     */
    public function testGetActionMappingsForServletRequest()
    {

        // create a mock action mapping
        $actionMappingInterface = 'AppserverIo\Routlt\ActionMappingInterface';
        $actionMapping = $this->getMockBuilder($actionMappingInterface)->onlyMethods(get_class_methods($actionMappingInterface))->getMock();

        // intialize the action mappings
        $actionMappings = array('/test' => $actionMapping);

        // create a mock servlet request instance
        $servletRequest = $this->getMockBuilder('AppserverIo\Psr\Servlet\Http\HttpServletRequestInterface')->getMock();
        $servletRequest->expects($this->once())
            ->method('getMethod')
            ->will($this->returnValue(HttpProtocol::METHOD_GET));

        // initialize the controller with mocked methods
        $controller = $this->getMockBuilder('AppserverIo\Routlt\ControllerServlet')->onlyMethods(array('getActionMappings'))->getMock();
        $controller->expects($this->once())
            ->method('getActionMappings')
            ->will($this->returnValue(array(HttpProtocol::METHOD_GET => $actionMappings)));

        // query whether we found the action mappings for the request method
        $this->assertSame($actionMappings, $controller->getActionMappingsForServletRequest($servletRequest));
    }

    /**
     * Test if the service() method catches a simple exception;
     *
     * @return void
     *
     */
    public function testServiceWithServletException()
    {
        $this->expectException(\AppserverIo\Psr\Servlet\ServletException::class);
        // create a mock servlet reques instance
        $servletRequest = $this->getMockBuilder('AppserverIo\Psr\Servlet\Http\HttpServletRequestInterface')->getMock();

        // create a mock servlet response instance
        $servletResponse = $this->getMockBuilder('AppserverIo\Psr\Servlet\Http\HttpServletResponseInterface')
            ->onlyMethods(get_class_methods('AppserverIo\Psr\Servlet\Http\HttpServletResponseInterface'))
            ->getMock();

        // mock the methods
        $servletResponse->expects($this->once())
            ->method('addHeader')
            ->with(HttpProtocol::HEADER_X_POWERED_BY, 'AppserverIo\Routlt\ControllerServlet')
            ->will($this->throwException(new \Exception('Invalid Header')));

        // initialize a new controller instance
        $controller = new ControllerServlet();

        // invoke the service() method
        $controller->service($servletRequest, $servletResponse);
    }
}
