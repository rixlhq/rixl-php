<?php

namespace Rixl\Sdk\Models\Videos\V1;

use Microsoft\Kiota\Abstractions\Enum;

class PosterFrameState extends Enum {
    public const P_O_S_T_E_R__F_R_A_M_E__S_T_A_T_E__U_N_S_P_E_C_I_F_I_E_D = "POSTER_FRAME_STATE_UNSPECIFIED";
    public const P_O_S_T_E_R__F_R_A_M_E__S_T_A_T_E__P_E_N_D_I_N_G = "POSTER_FRAME_STATE_PENDING";
    public const P_O_S_T_E_R__F_R_A_M_E__S_T_A_T_E__R_U_N_N_I_N_G = "POSTER_FRAME_STATE_RUNNING";
    public const P_O_S_T_E_R__F_R_A_M_E__S_T_A_T_E__D_O_N_E = "POSTER_FRAME_STATE_DONE";
    public const P_O_S_T_E_R__F_R_A_M_E__S_T_A_T_E__F_A_I_L_E_D = "POSTER_FRAME_STATE_FAILED";
    public const P_O_S_T_E_R__F_R_A_M_E__S_T_A_T_E__S_U_P_E_R_S_E_D_E_D = "POSTER_FRAME_STATE_SUPERSEDED";
}
