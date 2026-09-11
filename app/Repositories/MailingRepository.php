<?php

namespace App\Repositories;

use App\DTO\MailingDTO;
use App\Models\Mailing;

class MailingRepository
{
    public Mailing $mailing;

    public function __construct(
        Mailing $mailing
    ) {
        $this->mailing = $mailing;
    }

    public function create(MailingDTO $dto): MailingDTO
    {
        $mailing = $this->mailing::create($dto->toArray());
        return $dto->fromModel($mailing);
    }

    /**
     * @param  array<int, array{id: int, title: ?string, chat_id: ?string}>  $sentChats
     * @param  array<int, array{id: int, title: ?string, chat_id: ?string, error: string}>  $failedChats
     */
    public function recordResults(int $id, array $sentChats, array $failedChats): void
    {
        $this->mailing::whereKey($id)->update([
            'sent_chats' => $sentChats,
            'failed_chats' => $failedChats,
            'status' => Mailing::STATUS_COMPLETED,
        ]);
    }

    /**
     * Мёрджит результаты повторной отправки в уже существующие sent_chats/failed_chats:
     * чаты, которые были повторно отправлены, убираются из старых списков и заменяются
     * их новым исходом, а не повторно отправлявшиеся чаты остаются как были.
     *
     * @param  array<int, array{id: int, title: ?string, chat_id: ?string}>  $retriedSentChats
     * @param  array<int, array{id: int, title: ?string, chat_id: ?string, error: string}>  $retriedFailedChats
     */
    public function recordRetryResults(int $id, array $retriedSentChats, array $retriedFailedChats): void
    {
        $mailing = $this->mailing::findOrFail($id);

        $retriedIds = array_column([...$retriedSentChats, ...$retriedFailedChats], 'id');

        $remainingSent = collect($mailing->sent_chats ?? [])
            ->reject(fn (array $chat): bool => in_array($chat['id'], $retriedIds, true))
            ->values()
            ->all();

        $remainingFailed = collect($mailing->failed_chats ?? [])
            ->reject(fn (array $chat): bool => in_array($chat['id'], $retriedIds, true))
            ->values()
            ->all();

        $mailing->update([
            'sent_chats' => [...$remainingSent, ...$retriedSentChats],
            'failed_chats' => [...$remainingFailed, ...$retriedFailedChats],
            'status' => Mailing::STATUS_COMPLETED,
        ]);
    }
}
