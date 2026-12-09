<?php

namespace App\Application\Controllers;

use App\Domain\Congressus\Webhook\Member;
use App\Domain\DomainException\DuplicateException;
use App\Domain\Member\BirthdayRepositoryInterface;
use App\Domain\Member\Entities\Birthday;
use DateTimeImmutable;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Log\LoggerInterface;

final class BirthdaysController extends Controller
{
    public function __construct(
        LoggerInterface $logger,
		private readonly BirthdayRepositoryInterface $birthdays,
    ) {
        parent::__construct($logger);
    }

	public function index(Request $request, Response $response): Response
    {
        $birthdays = $this->birthdays->getTodays();
        $this->logger->info("Today's birthdays were viewed.");

        $birthdaysJsonSerializable = array_map(
            fn(Birthday $birthday): array => [
                'member_id' => $birthday->getMemberId(),
                'date_of_birth' => $birthday->getDateOfBirth()->format("Y-m-d"),
            ],
            $birthdays
        );

        return $this->respondWithJson($response, $birthdaysJsonSerializable);
    }

    public function store(Request $request, Response $response): Response
    {
        $member = Member::fromRequest($request);

        if (!$member->mayShowBirthday || $member->isDeleted || $member->isArchived) {
            return $this->respondOk($response);
        }

        if (!$member->memberId || !$member->dateOfBirth) {
            $this->logger->warning("Failed to create birthday: Missing required fields in webhook payload.");
            return $this->respondBadRequest($response, ['Missing required fields: member_id and date_of_birth']);
        }

        $birthday = new Birthday(
            memberId: $member->memberId,
            dateOfBirth: new DateTimeImmutable($member->dateOfBirth)
        );

        try {
            $this->birthdays->create($birthday);
            $this->logger->info("Created birthday for $member->memberId");
        } catch (DuplicateException $th) {
            return $this->respondBadRequest($response, ['Duplicate']);
        }

        return $this->respondOk($response);
    }
}
