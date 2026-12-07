<?php
defined('ABSPATH') || exit;
return json_decode(<<<'PUZZLE_JSON'
{
  "schema": 1,
  "id": "drveni-lavirint",
  "version": 4,
  "title": {
    "sr": "Put kroz godove",
    "en": "A path through the grain"
  },
  "story": {
    "sr": "Mesingani klin prati izdubljen kanal. Dve ručice pomeraju istu kočiju po različitim osama.",
    "en": "A brass follower travels in a carved channel. Two handles move the same carriage on different axes."
  },
  "hint": {
    "sr": "Prati vidljivi kanal do zvezde. Klin ne može proći kroz pune delove ploče.",
    "en": "Follow the visible channel to the star. The follower cannot pass through the solid plate."
  },
  "artifact": {
    "sr": "Mesingani amblem",
    "en": "Brass emblem"
  },
  "difficulty": "medium",
  "material": "wood",
  "parts": [
    {
      "id": "maze-x",
      "label": {
        "sr": "Vodoravna ručica",
        "en": "Horizontal handle"
      },
      "type": "slider",
      "max": 2,
      "initial": 0,
      "position": [
        -0.72,
        -0.35,
        1.2
      ],
      "size": [
        0.23,
        0.23,
        0.17
      ],
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {}
        },
        {
          "id": "1-to-0",
          "from": 1,
          "to": 0,
          "requires": {}
        },
        {
          "id": "1-to-2",
          "from": 1,
          "to": 2,
          "requires": {}
        },
        {
          "id": "2-to-1",
          "from": 2,
          "to": 1,
          "requires": {}
        }
      ],
      "appearance": "panel",
      "visual": {
        "face": "front",
        "mark": "↔",
        "motion": {
          "mode": "translate",
          "axis": "x",
          "travel": 1.35
        },
        "cross": "maze-y"
      }
    },
    {
      "id": "maze-y",
      "label": {
        "sr": "Uspravna ručica",
        "en": "Vertical handle"
      },
      "type": "slider",
      "max": 2,
      "initial": 0,
      "position": [
        1.2,
        -0.35,
        1.2
      ],
      "size": [
        0.22,
        0.22,
        0.16
      ],
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {}
        },
        {
          "id": "1-to-0",
          "from": 1,
          "to": 0,
          "requires": {}
        },
        {
          "id": "1-to-2",
          "from": 1,
          "to": 2,
          "requires": {}
        },
        {
          "id": "2-to-1",
          "from": 2,
          "to": 1,
          "requires": {}
        }
      ],
      "appearance": "panel",
      "visual": {
        "face": "front",
        "mark": "↕",
        "motion": {
          "mode": "translate",
          "axis": "y",
          "travel": 0.9
        }
      }
    },
    {
      "id": "bolt",
      "label": {
        "sr": "Klin izlazne kapije",
        "en": "Exit gate pin"
      },
      "type": "removable",
      "max": 1,
      "initial": 0,
      "position": [
        0.63,
        0.72,
        1.2
      ],
      "size": [
        0.2,
        0.2,
        0.16
      ],
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {
            "maze-x": 2,
            "maze-y": 2
          }
        },
        {
          "id": "1-to-0",
          "from": 1,
          "to": 0,
          "requires": {}
        }
      ],
      "appearance": "bolt",
      "visual": {
        "face": "front",
        "motion": {
          "mode": "translate",
          "axis": "z",
          "travel": 0.15
        }
      }
    },
    {
      "id": "lid",
      "label": {
        "sr": "Poklopac komore",
        "en": "Chamber lid"
      },
      "type": "hinge",
      "max": 1,
      "initial": 0,
      "position": [
        0,
        0.9,
        0
      ],
      "size": [
        2.8,
        0.18,
        2.05
      ],
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {
            "bolt": 1
          }
        },
        {
          "id": "1-to-0",
          "from": 1,
          "to": 0,
          "requires": {}
        }
      ],
      "appearance": "mechanism",
      "visual": {
        "face": "front",
        "mark": "",
        "motion": {
          "mode": "rotate",
          "axis": "x",
          "travel": -1.5,
          "pivot": [
            0,
            0,
            -1.02
          ]
        }
      }
    }
  ],
  "win": {
    "lid": 1
  },
  "author": "Đorđe Cvjetan",
  "license": "Original procedural content; project license",
  "sources": [
    "Original procedural design; principles researched, no third-party model or drawing copied."
  ],
  "reviewed_on": "2026-12-07",
  "fiction": true,
  "practice": false,
  "inscription": {
    "sr": "Prati vođice, oslonce i mesta na kojima se delovi dodiruju.",
    "en": "Follow the guides, supports and points where the parts meet."
  },
  "construction": {
    "shape": "labyrinth",
    "finish": "walnut",
    "treasure": "star",
    "marks": [
      "→  ↑  →  ↑",
      "⌖"
    ],
    "assembly": "linked-v1"
  },
  "interlocks": [
    {
      "when": {
        "bolt": 1
      },
      "requires": {
        "maze-x": 2,
        "maze-y": 2
      }
    },
    {
      "when": {
        "lid": 1
      },
      "requires": {
        "bolt": 1
      }
    }
  ],
  "channels": [
    {
      "parts": [
        "maze-x",
        "maze-y"
      ],
      "cells": [
        [
          0,
          0
        ],
        [
          1,
          0
        ],
        [
          1,
          1
        ],
        [
          2,
          1
        ],
        [
          2,
          2
        ],
        [
          0,
          1
        ]
      ]
    }
  ]
}
PUZZLE_JSON
,true);
