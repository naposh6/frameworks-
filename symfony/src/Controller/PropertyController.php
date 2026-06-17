<?php

namespace App\Controller;

use App\Entity\Property;
use App\Repository\PropertyRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/properties', name: 'api_properties_')]
class PropertyController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $em,
        private PropertyRepository $repository,
        private ValidatorInterface $validator,
    ) {}

    // GET /api/properties
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(): JsonResponse
    {
        $properties = $this->repository->findAll();

        return $this->json(
            array_map(fn(Property $p) => $p->toArray(), $properties),
            Response::HTTP_OK
        );
    }

    // GET /api/properties/{id}
    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $property = $this->repository->find($id);

        if (!$property) {
            return $this->json(['error' => 'Property not found'], Response::HTTP_NOT_FOUND);
        }

        return $this->json($property->toArray(), Response::HTTP_OK);
    }

    // POST /api/properties
    #[Route('', name: 'create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!$data) {
            return $this->json(['error' => 'Invalid JSON body'], Response::HTTP_BAD_REQUEST);
        }

        $property = new Property();
        $property->setTitle($data['title'] ?? '');
        $property->setAddress($data['address'] ?? '');
        $property->setPrice((float)($data['price'] ?? 0));
        $property->setArea((float)($data['area'] ?? 0));
        $property->setType($data['type'] ?? '');

        $errors = $this->validator->validate($property);
        if (count($errors) > 0) {
            return $this->json($this->formatErrors($errors), Response::HTTP_BAD_REQUEST);
        }

        $this->em->persist($property);
        $this->em->flush();

        return $this->json($property->toArray(), Response::HTTP_CREATED);
    }

    // PATCH /api/properties/{id}
    #[Route('/{id}', name: 'update', methods: ['PATCH'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $property = $this->repository->find($id);

        if (!$property) {
            return $this->json(['error' => 'Property not found'], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);

        if (!$data) {
            return $this->json(['error' => 'Invalid JSON body'], Response::HTTP_BAD_REQUEST);
        }

        if (isset($data['title']))   $property->setTitle($data['title']);
        if (isset($data['address'])) $property->setAddress($data['address']);
        if (isset($data['price']))   $property->setPrice((float)$data['price']);
        if (isset($data['area']))    $property->setArea((float)$data['area']);
        if (isset($data['type']))    $property->setType($data['type']);

        $errors = $this->validator->validate($property);
        if (count($errors) > 0) {
            return $this->json($this->formatErrors($errors), Response::HTTP_BAD_REQUEST);
        }

        $this->em->flush();

        return $this->json($property->toArray(), Response::HTTP_OK);
    }

    // DELETE /api/properties/{id}
    #[Route('/{id}', name: 'delete', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $property = $this->repository->find($id);

        if (!$property) {
            return $this->json(['error' => 'Property not found'], Response::HTTP_NOT_FOUND);
        }

        $this->em->remove($property);
        $this->em->flush();

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }

    private function formatErrors(\Symfony\Component\Validator\ConstraintViolationListInterface $errors): array
    {
        $result = [];
        foreach ($errors as $error) {
            $result[$error->getPropertyPath()] = $error->getMessage();
        }
        return ['errors' => $result];
    }
}