\documentclass[10pt,a4paper]{article}

\usepackage[utf8]{inputenc}
\usepackage{geometry}
\usepackage{tabularx}
\usepackage{array}
\usepackage{xcolor}

\renewcommand{\familydefault}{\sfdefault}

\geometry{a4paper,left=12mm,right=12mm,top=12mm,bottom=12mm}
\setlength\parindent{0pt}
\setlength\tabcolsep{5pt}
\pagenumbering{gobble}

\definecolor{header}{HTML}{343A40}
\definecolor{border}{HTML}{CED4DA}
\definecolor{badge}{HTML}{DC3545}

\newcommand{\tripTitle}{@latex($tripTitle)}
\newcommand{\tripType}{@latex($tripType)}
\newcommand{\tripState}{@latex($tripState)}
\newcommand{\sofiaId}{@latex($sofiaId)}
\newcommand{\firstName}{@latex($firstName)}
\newcommand{\lastName}{@latex($lastName)}
\newcommand{\academicDegrees}{@latex($academicDegrees)}
\newcommand{\address}{@latex($address)}
\newcommand{\personalId}{@latex($personalId)}
\newcommand{\personalIdAttendance}{@latex($personalIdAttendance)}
\newcommand{\department}{@latex($department)}
\newcommand{\iban}{@latex($iban)}
\newcommand{\placeStart}{@latex($placeStart)}
\newcommand{\datetimeStart}{@latex($datetimeStart)}
\newcommand{\placeEnd}{@latex($placeEnd)}
\newcommand{\datetimeEnd}{@latex($datetimeEnd)}
\newcommand{\transport}{@latex($transport)}
\newcommand{\destination}{@latex($destination)}
\newcommand{\country}{@latex($country)}
\newcommand{\purpose}{@latex($purpose)}
\newcommand{\purposeDetails}{@latex($purposeDetails)}
\newcommand{\sppSymbol}{@latex($sppSymbol)}
\newcommand{\reimbursementSppSymbol}{@latex($reimbursementSppSymbol)}
\newcommand{\reimbursementDate}{@latex($reimbursementDate)}
\newcommand{\organiserName}{@latex($organiserName)}
\newcommand{\organiserAddress}{@latex($organiserAddress)}
\newcommand{\organiserIco}{@latex($organiserIco)}
\newcommand{\organiserIban}{@latex($organiserIban)}
\newcommand{\conferenceFeeAmount}{@latex($conferenceFeeAmount)}
\newcommand{\tripNote}{@latex($tripNote)}
\newcommand{\checkbox}{\fbox{\rule{0pt}{2mm}\hspace{2mm}}}
\newcommand{\checkedcheckbox}{\fbox{\rule{0pt}{2mm}\textbf{X}}}

\newcommand{\sectionTitle}[1]{%
    \par\vspace{10pt}%
    {\bfseries #1}\par\vspace{5pt}%
    {\color{border}\hrule}\vspace{7pt}%
}
\newcommand{\field}[2]{%
    \begin{minipage}[t]{\linewidth}%
        {#1}\par\vspace{5pt}%
        \fcolorbox{border}{white}{%
            \parbox{\dimexpr\linewidth-2\fboxsep-2\fboxrule\relax}{\strut #2\strut}%
        }%
        \vspace{4pt}%
    \end{minipage}%
}
\newcommand{\longfield}[2]{%
    \par\noindent%
    \begin{minipage}[t]{\linewidth}%
        {#1}\par\vspace{5pt}%
        \fcolorbox{border}{white}{%
            \parbox[t][4\baselineskip][t]{\dimexpr\linewidth-2\fboxsep-2\fboxrule\relax}{\strut #2}%
        }%
        \vspace{4pt}%
    \end{minipage}%
}

\begin{document}

\noindent\colorbox{header}{%
    \parbox{\dimexpr\linewidth-2\fboxsep\relax}{%
        \color{white}\raisebox{1pt}{\small\bfseries\MakeUppercase{\tripTitle}}%
    }%
}

\vspace{8pt}
\colorbox{badge}{\color{white}\footnotesize\strut\tripType}\hspace{4pt}%
\colorbox{badge}{\color{white}\footnotesize\strut Stav: \tripState}\hspace{4pt}%
\colorbox{badge}{\color{white}\footnotesize\strut Identifikátor: \sofiaId}\par\vspace{8pt}

\field{Identifikátor}{\sofiaId}

\sectionTitle{Osobné údaje}
\begin{tabularx}{\linewidth}{@{}XXX@{}}
    \field{Meno}{\firstName} & \field{Priezvisko}{\lastName} & \field{Tituly}{\academicDegrees} \\
\end{tabularx}
\vspace{6pt}
\field{Bydlisko}{\address}
\vspace{6pt}
\begin{tabularx}{\linewidth}{@{}XX@{}}
    \field{Osobné číslo}{\personalId} & \field{Pracovisko}{\department} \\
\end{tabularx}
\vspace{6pt}
\field{Číslo účtu}{\iban}

\sectionTitle{Začiatok a koniec cesty}
\begin{tabularx}{\linewidth}{@{}XX@{}}
    \field{Začiatok cesty -- miesto}{\placeStart} & \field{Koniec cesty -- miesto}{\placeEnd} \\
    \field{Dátum a čas začiatku}{\datetimeStart} & \field{Dátum a čas konca}{\datetimeEnd} \\
\end{tabularx}
\vspace{6pt}
\field{Dopravný prostriedok}{\transport}\par
\longfield{Spolucestujúci}{@foreach($coTravelers as $name)@latex($name)\newline @endforeach}

\sectionTitle{Cieľ cesty}
\begin{tabularx}{\linewidth}{@{}XX@{}}
    \field{Miesto}{\destination} & \field{Štát}{\country} \\
\end{tabularx}
\field{Účel cesty}{\purpose}
\longfield{Inštitúcia}{\purposeDetails}

@if($hasContributionsSection)
\sectionTitle{Prínos pre fakultu}
@foreach($contributionOptions as $contribution)
\noindent\checkbox\hspace{5pt}@latex($contribution['name'])\par
@if($contribution['detail'] !== '')
\hspace{18pt}\textbf{Špecifikácia:} @latex($contribution['detail'])\par
@endif
\vspace{4pt}
@endforeach
@endif

\newpage
\sectionTitle{Financovanie}
\field{ŠPP prvok 1}{\sppSymbol}
\vspace{6pt}
@if($hasReimbursement)
\noindent\checkedcheckbox\hspace{5pt}Refundovať\par
@else
\noindent\checkbox\hspace{5pt}Refundovať\par
@endif
@if($hasReimbursement)
\vspace{4pt}
\begin{tabularx}{\linewidth}{@{}XX@{}}
    \field{ŠPP prvok 2 -- refundácia}{\reimbursementSppSymbol} & \field{Dátum vrátenia peňazí}{\reimbursementDate} \\
\end{tabularx}
@endif

\sectionTitle{Úhrada konferenčného poplatku}
@if($hasConferenceFee)
\noindent\checkedcheckbox\hspace{5pt}Mám záujem o úhradu konferenčného poplatku pred cestou priamo z pracoviska\par
@else
\noindent\checkbox\hspace{5pt}Mám záujem o úhradu konferenčného poplatku pred cestou priamo z pracoviska\par
@endif
@if($hasConferenceFee)
\vspace{6pt}
\begin{tabularx}{\linewidth}{@{}XX@{}}
    \field{Názov organizácie}{\organiserName} & \field{IČO}{\organiserIco} \\
    \field{Adresa organizácie}{\organiserAddress} & \field{Suma}{\conferenceFeeAmount} \\
\end{tabularx}
\vspace{6pt}
\field{Číslo účtu organizácie}{\organiserIban}
@endif

@if($personalIdAttendance !== '')
\sectionTitle{Osobné číslo v systéme Dochádzky}
\field{Osobné číslo cestujúceho}{\personalIdAttendance}
@endif

\sectionTitle{Poznámka k ceste}
\longfield{}{\tripNote}

\end{document}
