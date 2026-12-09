<?php

declare(strict_types=1);

namespace App\Application\Controllers;

use App\Domain\DomainException\DuplicateException;
use App\Domain\DomainException\InvalidException;
use App\Domain\DomainException\NotFoundException;
use App\Domain\Member\Entities\RfidRegistration;
use App\Domain\Member\RfidRepositoryInterface;
use DateTimeImmutable;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Log\LoggerInterface;
use Respect\Validation\Exceptions\NestedValidationException;
use Respect\Validation\Validator as v;

final class RfidController extends Controller
{
    public function __construct(
        LoggerInterface $logger,
        private readonly RfidRepositoryInterface $rfidRepository,
    ) {
        parent::__construct($logger);
    }

    /**
     * GET /members/rfid/{rfid}
     */ 
    public function show(Request $request, Response $response, array $args): Response
    {
        try {
            $registration = $this->rfidRepository->get($args['rfid']);
        } catch (NotFoundException $th) {
            return $this->respondNotFound($response);
        }

        return $this->respondWithRfidRegistration($response, $registration);
    }

    /**
     * POST /members/rfid/activate/{token}
     */
    public function activate(Request $request, Response $response, array $args): Response
    {
        try {
            $registration = $this->rfidRepository->activate($args['token']);
        } catch (DuplicateException $th) {
            return $this->respondBadRequest($response, ['Already activated']);
        } catch (InvalidException $th) {
            return $this->respondBadRequest($response, ['Token no longer valid']);
        } catch (NotFoundException $th) {
            return $this->respondNotFound($response);
        }

        return $this->respondWithRfidRegistration($response, $registration);
    }
    
    /**
     * DELETE /members/rfid/{rfid}
     */
    public function delete(Request $request, Response $response, array $args): Response
    {
        $this->rfidRepository->clear($args['rfid']);

        return $this->respondNoContent($response);
    }
    
    /**
     * PUT /members/{id}/rfid/{rfid}
     */
    public function store(Request $request, Response $response, array $args): Response
    {
        $validator = v::key(
            'activation_token_hash',
            v::stringType(),
            true
        )->key(
            'activation_token_valid_until',
            v::dateTime(\DateTime::RFC3339),
            true
        );

        $data = (array) $request->getParsedBody();

        try {
            $validator->assert($data);
        } catch (NestedValidationException $e) {
            return $this->respondBadRequest($response, ['Activation data missing']);
        }

        $registration = RfidRegistration::createUnactivated(
            rfid: $args['rfid'],
            memberId: (int) $args['id'],
            activationTokenHash: $data['activation_token_hash'],
            activationTokenValidUntil: new DateTimeImmutable($data['activation_token_valid_until']),
        );
        
        $this->rfidRepository->add($registration);
        return $this->respondWithRfidRegistration($response, $registration, 201);
    }

    private function respondWithRfidRegistration(Response $response, RfidRegistration $registration, int $status = 200): Response
    {
        $serializable = [
            'rfid' => $registration->rfid,
            'memberId' => $registration->memberId,
            'isActivated' => $registration->isActivated,
        ];

        if (!$registration->isActivated)
            $serializable += [
                'activation_token_hash' => $registration->activationTokenHash,
                'activation_token_valid_until' => $registration->activationTokenValidUntil,
            ];

        return $this->respondWithJson($response, $serializable, $status);
    }
}
