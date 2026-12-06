<?php

namespace App\Application\Controllers;

use App\Domain\DomainException\DuplicateException;
use App\Domain\Event\EventPinRepositoryInterface;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Log\LoggerInterface;

final class EventPinsController extends Controller
{
    public function __construct(
        LoggerInterface $logger,
		private readonly EventPinRepositoryInterface $eventPins,
    ) {
        parent::__construct($logger);
    }

	/**
	 * GET /events/pins
	 * Lists all pinned event IDs
	 */
	public function index(Request $request, Response $response): Response
	{
		$pins = $this->eventPins->getAll();

		return $this->respondWithJson($response, $pins);
	}

	/**
	 * PUT /events/pins/{id}
	 * Pins the event with the given ID
	 */
	public function update(Request $request, Response $response, array $args): Response
	{
		$id = (int) $args['id'];

		try {
			$this->eventPins->pin($id);
			return $this->respondCreated($response);
		} catch (DuplicateException $th) {
			return $this->respondNoContent($response);
		}
	}

	/**
	 * DELETE /events/pins/{id}
	 * Unpins the event with the given ID
	 */
	public function destroy(Request $request, Response $response, array $args): Response
	{
		$id = (int) $args['id'];

		$this->eventPins->unpin($id);

		return $this->respondNoContent($response);
	}
}
