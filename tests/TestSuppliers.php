<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use PDO;

class TestSuppliers extends TestCase
{
    private $pdo;
    private $supplierController;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->supplierController = new SupplierController($this->pdo);
    }

    public function testGetSuppliers()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([]);

        $stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Supplier 1'],
                ['id' => 2, 'name' => 'Supplier 2'],
            ]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM suppliers')
            ->willReturn($stmt);

        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);

        $result = $this->supplierController->getSuppliers($request, $response);

        $this->assertEquals(200, $result->getStatusCode());
        $this->assertEquals([
            ['id' => 1, 'name' => 'Supplier 1'],
            ['id' => 2, 'name' => 'Supplier 2'],
        ], json_decode($result->getBody()->getContents(), true));
    }

    public function testGetSupplierById()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([1]);

        $stmt->expects($this->once())
            ->method('fetch')
            ->willReturn(['id' => 1, 'name' => 'Supplier 1']);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM suppliers WHERE id = ?')
            ->willReturn($stmt);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $response = $this->createMock(ResponseInterface::class);

        $result = $this->supplierController->getSupplierById($request, $response);

        $this->assertEquals(200, $result->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'Supplier 1'], json_decode($result->getBody()->getContents(), true));
    }

    public function testCreateSupplier()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['name' => 'New Supplier']);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO suppliers (name) VALUES (?)')
            ->willReturn($stmt);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn(['name' => 'New Supplier']);

        $response = $this->createMock(ResponseInterface::class);

        $result = $this->supplierController->createSupplier($request, $response);

        $this->assertEquals(201, $result->getStatusCode());
        $this->assertEquals(['message' => 'Supplier created successfully'], json_decode($result->getBody()->getContents(), true));
    }

    public function testUpdateSupplier()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([1, 'Updated Supplier']);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE suppliers SET name = ? WHERE id = ?')
            ->willReturn($stmt);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn(['name' => 'Updated Supplier']);

        $response = $this->createMock(ResponseInterface::class);

        $result = $this->supplierController->updateSupplier($request, $response);

        $this->assertEquals(200, $result->getStatusCode());
        $this->assertEquals(['message' => 'Supplier updated successfully'], json_decode($result->getBody()->getContents(), true));
    }

    public function testDeleteSupplier()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([1]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM suppliers WHERE id = ?')
            ->willReturn($stmt);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $response = $this->createMock(ResponseInterface::class);

        $result = $this->supplierController->deleteSupplier($request, $response);

        $this->assertEquals(200, $result->getStatusCode());
        $this->assertEquals(['message' => 'Supplier deleted successfully'], json_decode($result->getBody()->getContents(), true));
    }
}