 <x-mail::message>
     # Nouveau message depuis le portfolio

     ---

     ##**Informations de l'expéditeur**

     - **Nom :** {{ $contactMessage->name }}
     - **E-mail :** {{ $contactMessage->email }}

     ---

     ##Contenu du message**

     <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
         style="border: 1px solid #d1d5db; border-radius: 6px;">
         <tr>
             <td style="padding: 16px; color: #374151; line-height: 1.6;">
                 {{ $contactMessage->message }}
             </td>
         </tr>
     </table>

     ---

     *Vous pouvez répondre directement à cet e-mail pour contacter l'expéditeur.*

 </x-mail::message>
