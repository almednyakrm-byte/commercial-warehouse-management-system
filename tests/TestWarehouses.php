<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\WarehousesController;
use App\Repository\WarehousesRepository;
use App\Service\WarehousesService;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class TestWarehouses extends TestCase
{
    private $warehousesController;
    private $warehousesRepository;
    private $warehousesService;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock('PDO');
        $this->warehousesRepository = $this->createMock(WarehousesRepository::class);
        $this->warehousesService = $this->createMock(WarehousesService::class);
        $this->warehousesController = new WarehousesController($this->warehousesRepository, $this->warehousesService, $this->pdo);
    }

    public function testGetWarehouses(): void
    {
        $this->warehousesRepository->expects($this->once())
            ->method('findAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Warehouse 1'],
                ['id' => 2, 'name' => 'Warehouse 2'],
            ]);

        $response = $this->warehousesController->getWarehouses();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testCreateWarehouse(): void
    {
        $request = new Request([], [], ['name' => 'New Warehouse']);
        $this->warehousesService->expects($this->once())
            ->method('createWarehouse')
            ->with(['name' => 'New Warehouse'])
            ->willReturn(['id' => 3, 'name' => 'New Warehouse']);

        $response = $this->warehousesController->createWarehouse($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testUpdateWarehouse(): void
    {
        $request = new Request([], [], ['name' => 'Updated Warehouse'], ['id' => 1]);
        $this->warehousesService->expects($this->once())
            ->method('updateWarehouse')
            ->with(['id' => 1, 'name' => 'Updated Warehouse'])
            ->willReturn(['id' => 1, 'name' => 'Updated Warehouse']);

        $response = $this->warehousesController->updateWarehouse($request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testDeleteWarehouse(): void
    {
        $request = new Request([], [], [], ['id' => 1]);
        $this->warehousesRepository->expects($this->once())
            ->method('delete')
            ->with(1);

        $response = $this->warehousesController->deleteWarehouse($request);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}



// WarehousesController.php
namespace App\Controller;

use App\Repository\WarehousesRepository;
use App\Service\WarehousesService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class WarehousesController
{
    private $warehousesRepository;
    private $warehousesService;
    private $pdo;

    public function __construct(WarehousesRepository $warehousesRepository, WarehousesService $warehousesService, PDO $pdo)
    {
        $this->warehousesRepository = $warehousesRepository;
        $this->warehousesService = $warehousesService;
        $this->pdo = $pdo;
    }

    public function getWarehouses(): Response
    {
        $warehouses = $this->warehousesRepository->findAll();
        return new Response(json_encode($warehouses), Response::HTTP_OK, ['Content-Type' => 'application/json']);
    }

    public function createWarehouse(Request $request): Response
    {
        $warehouse = $this->warehousesService->createWarehouse($request->request->all());
        return new Response(json_encode($warehouse), Response::HTTP_CREATED, ['Content-Type' => 'application/json']);
    }

    public function updateWarehouse(Request $request): Response
    {
        $warehouse = $this->warehousesService->updateWarehouse($request->request->all(), $request->attributes->get('id'));
        return new Response(json_encode($warehouse), Response::HTTP_OK, ['Content-Type' => 'application/json']);
    }

    public function deleteWarehouse(Request $request): Response
    {
        $this->warehousesRepository->delete($request->attributes->get('id'));
        return new Response('', Response::HTTP_NO_CONTENT);
    }
}