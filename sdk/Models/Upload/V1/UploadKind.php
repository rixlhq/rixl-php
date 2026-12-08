<?php

namespace Rixl\Sdk\Models\Upload\V1;

use Microsoft\Kiota\Abstractions\Enum;

class UploadKind extends Enum {
    public const U_P_L_O_A_D__K_I_N_D__U_N_S_P_E_C_I_F_I_E_D = "UPLOAD_KIND_UNSPECIFIED";
    public const U_P_L_O_A_D__K_I_N_D__V_I_D_E_O = "UPLOAD_KIND_VIDEO";
    public const U_P_L_O_A_D__K_I_N_D__I_M_A_G_E = "UPLOAD_KIND_IMAGE";
}
