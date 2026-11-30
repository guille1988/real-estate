export interface TwoFactorChallengeFormInterface {
    [key: string]: string;
    code: string;
    recoveryCode: string;
}
