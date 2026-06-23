<?php

class ClaimController extends BaseModel
{
    public function createClaim(int $foundItemId, int $userId, string $note): bool
    {
        if ($this->userHasPendingClaim($foundItemId, $userId)) {
            flash('error', 'You already have a pending claim for this item.');
            return false;
        }

        return (new Claim($this->pdo))->create([
            'found_item_id' => $foundItemId,
            'user_id' => $userId,
            'note' => $note,
            'status' => 'pending',
        ]);
    }

    public function getClaimsByFoundItem(int $foundItemId): array
    {
        return (new Claim($this->pdo))->findByFoundItem($foundItemId);
    }

    public function getClaimsForUser(int $userId): array
    {
        return (new Claim($this->pdo))->findByUser($userId);
    }

    public function getPendingClaims(): array
    {
        return (new Claim($this->pdo))->findPending();
    }

    public function userHasPendingClaim(int $foundItemId, int $userId): bool
    {
        return (new Claim($this->pdo))->userHasPendingClaim($foundItemId, $userId);
    }

    public function approveClaim(int $claimId, int $adminId): bool
    {
        return (new Claim($this->pdo))->approve($claimId, $adminId);
    }

    public function rejectClaim(int $claimId, int $adminId): bool
    {
        return (new Claim($this->pdo))->reject($claimId, $adminId);
    }
}
